<?php
// Protección del panel: solo administradores autenticados.
// Se incluye al inicio de CADA página/acción de /admin (excepto conexion.php).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION["id_usuario"]) ||
    ($_SESSION["rol"] ?? "") !== "admin"
) {
    header("Location: ../app/views/login.html?error=acceso");
    exit;
}

require_once __DIR__ . "/conexion.php";

// La cuenta debe seguir existiendo, activa y con rol admin en la BD
// (si se desactiva o se le quita el rol, pierde acceso de inmediato).
$stmt_auth = $conexion->prepare(
    "SELECT rol, activo FROM usuarios WHERE id_usuario = ?"
);
$stmt_auth->bind_param("i", $_SESSION["id_usuario"]);
$stmt_auth->execute();
$fila_auth = $stmt_auth->get_result()->fetch_assoc();
$stmt_auth->close();

if (!$fila_auth || $fila_auth["rol"] !== "admin" || (int) $fila_auth["activo"] !== 1) {
    $_SESSION = [];
    session_destroy();
    header("Location: ../app/views/login.html?error=acceso");
    exit;
}

// ---------- Utilidades compartidas ----------

function e($valor): string
{
    return htmlspecialchars((string) ($valor ?? ""), ENT_QUOTES, "UTF-8");
}

function csrf_token(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

// Para acciones POST: corta la ejecución si el token no coincide.
function csrf_validar(): void
{
    $enviado = $_POST["csrf"] ?? "";
    if (
        $_SERVER["REQUEST_METHOD"] !== "POST" ||
        !hash_equals($_SESSION["csrf"] ?? "", $enviado)
    ) {
        http_response_code(403);
        die("Solicitud no válida.");
    }
}

function flash(string $tipo, string $texto): void
{
    $_SESSION["flash"] = ["tipo" => $tipo, "texto" => $texto];
}

function redirigir(string $url): void
{
    header("Location: " . $url);
    exit;
}

function dinero($monto): string
{
    return "₡" . number_format((float) $monto, 2, ",", ".");
}
