<?php
// Funciones compartidas para el módulo de reservaciones.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/admin/conexion.php";

function reserva_e($valor): string
{
    return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
}

function reserva_cliente(): void
{
    if (
        !isset($_SESSION["id_usuario"]) ||
        ($_SESSION["rol"] ?? "") !== "cliente"
    ) {
        header("Location: app/views/login.html?error=acceso");
        exit;
    }
}

function reserva_csrf_token(): string
{
    if (empty($_SESSION["csrf_reservas"])) {
        $_SESSION["csrf_reservas"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_reservas"];
}

function reserva_csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' .
        reserva_e(reserva_csrf_token()) . '">';
}

function reserva_csrf_validar(): void
{
    $token = $_POST["csrf"] ?? "";
    if (
        $_SERVER["REQUEST_METHOD"] !== "POST" ||
        !hash_equals($_SESSION["csrf_reservas"] ?? "", $token)
    ) {
        http_response_code(403);
        exit("La solicitud no es válida. Recargue la página e inténtelo nuevamente.");
    }
}

function reserva_flash(string $tipo, string $mensaje): void
{
    $_SESSION["flash_reservas"] = ["tipo" => $tipo, "mensaje" => $mensaje];
}

function reserva_mostrar_flash(): void
{
    if (!empty($_SESSION["flash_reservas"])) {
        $flash = $_SESSION["flash_reservas"];
        unset($_SESSION["flash_reservas"]);
        echo '<div class="mensaje mensaje-' . reserva_e($flash["tipo"]) . '">' .
            reserva_e($flash["mensaje"]) . '</div>';
    }
}

function reserva_redirigir(string $url): void
{
    header("Location: " . $url);
    exit;
}

function reserva_dias(string $inicio, string $fin): int
{
    $fechaInicio = DateTime::createFromFormat("!Y-m-d", $inicio);
    $fechaFin = DateTime::createFromFormat("!Y-m-d", $fin);

    if (
        !$fechaInicio || !$fechaFin ||
        $fechaInicio->format("Y-m-d") !== $inicio ||
        $fechaFin->format("Y-m-d") !== $fin ||
        $fechaFin <= $fechaInicio
    ) {
        return 0;
    }

    return (int) $fechaInicio->diff($fechaFin)->days;
}

function reserva_validar_fechas(string $inicio, string $fin): string
{
    $hoy = date("Y-m-d");

    if ($inicio === "" || $fin === "") {
        return "Debe seleccionar las fechas de retiro y devolución.";
    }
    if ($inicio < $hoy) {
        return "La fecha de retiro no puede ser anterior a hoy.";
    }
    if (reserva_dias($inicio, $fin) < 1) {
        return "La fecha de devolución debe ser posterior a la fecha de retiro.";
    }

    return "";
}

function reserva_disponible(
    mysqli $conexion,
    int $idVehiculo,
    string $nombreVehiculo,
    string $inicio,
    string $fin,
    int $excluirId = 0
): bool {
    $sql = "SELECT COUNT(*) AS total
            FROM reservas
            WHERE (id_vehiculo = ? OR (id_vehiculo IS NULL AND vehiculo = ?))
              AND estado IN ('pendiente', 'confirmada')
              AND fecha_inicio <= ?
              AND fecha_fin >= ?
              AND id_reserva <> ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("isssi", $idVehiculo, $nombreVehiculo, $fin, $inicio, $excluirId);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_assoc()["total"];
    $stmt->close();

    return $total === 0;
}

function reserva_enviar_correo(
    string $destinatario,
    string $nombre,
    int $idReserva,
    string $vehiculo,
    string $inicio,
    string $fin,
    float $total
): bool {
    // XAMPP necesita tener configurado sendmail/SMTP para que mail() pueda enviar.
    $remitente = getenv("RENTCAR_MAIL_FROM") ?: "no-reply@rutaticar.com";
    $nombreRemitente = getenv("RENTCAR_MAIL_NAME") ?: "Ruta Tica Rent a Car";

    $asunto = "Confirmación de reservación RT-" . $idReserva;
    $cuerpo = "Hola " . $nombre . ",\n\n" .
        "Su solicitud de reservación fue registrada correctamente.\n\n" .
        "Código: RT-" . $idReserva . "\n" .
        "Vehículo: " . $vehiculo . "\n" .
        "Retiro: " . $inicio . "\n" .
        "Devolución: " . $fin . "\n" .
        "Total: ₡" . number_format($total, 2, ",", ".") . "\n\n" .
        "Estado: pendiente de confirmación.\n\n" .
        "Gracias por elegir Ruta Tica Rent a Car.";

    $cabeceras = "From: " . $nombreRemitente . " <" . $remitente . ">\r\n";
    $cabeceras .= "Reply-To: " . $remitente . "\r\n";
    $cabeceras .= "Content-Type: text/plain; charset=UTF-8\r\n";

    return @mail($destinatario, "=?UTF-8?B?" . base64_encode($asunto) . "?=", $cuerpo, $cabeceras);
}
