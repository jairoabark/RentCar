<?php
require_once __DIR__ . "/reservas_common.php";
reserva_cliente();

$idReserva = (int) ($_GET["id"] ?? $_POST["id_reserva"] ?? 0);
$stmt = $conexion->prepare(
    "SELECT id_reserva, vehiculo, fecha_inicio, fecha_fin, precio_total, estado
     FROM reservas WHERE id_reserva = ? AND id_usuario = ?"
);
$stmt->bind_param("ii", $idReserva, $_SESSION["id_usuario"]);
$stmt->execute();
$reserva = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$reserva) {
    reserva_flash("error", "No se encontró la reservación solicitada.");
    reserva_redirigir("mis-reservas.php");
}
if (!in_array($reserva["estado"], ["pendiente", "confirmada"], true)) {
    reserva_flash("error", "Esta reservación ya está cancelada o finalizada.");
    reserva_redirigir("mis-reservas.php");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    reserva_csrf_validar();
    $motivo = trim($_POST["motivo"] ?? "");
    $comentario = trim($_POST["comentario"] ?? "");
    $motivosValidos = ["planes", "precio", "vehiculo", "otro"];

    if (!in_array($motivo, $motivosValidos, true)) {
        reserva_flash("error", "Seleccione un motivo para cancelar.");
        reserva_redirigir("cancelar-reserva.php?id=" . $idReserva);
    }

    $detalle = $motivo . ($comentario !== "" ? ": " . $comentario : "");
    $stmt = $conexion->prepare(
        "UPDATE reservas SET estado = 'cancelada', motivo_cancelacion = ?
         WHERE id_reserva = ? AND id_usuario = ? AND estado IN ('pendiente','confirmada')"
    );
    $stmt->bind_param("sii", $detalle, $idReserva, $_SESSION["id_usuario"]);
    $stmt->execute();
    $afectadas = $stmt->affected_rows;
    $stmt->close();

    if ($afectadas === 1) {
        reserva_flash("exito", "La reservación RT-" . $idReserva . " fue cancelada correctamente.");
    } else {
        reserva_flash("error", "No fue posible cancelar la reservación. Actualice la página e inténtelo nuevamente.");
    }
    reserva_redirigir("mis-reservas.php");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancelar reservación - Ruta Tica Rent a Car</title>
    <link rel="stylesheet" href="public/css/diseno.css">
    <link rel="stylesheet" href="public/css/reservacion.css">
</head>
<body>
<div class="container">
    <header class="site-header"><div class="container-inner header-inner">
        <h1 class="logo">Ruta Tica Rent a Car</h1>
        <nav class="main-nav"><ul>
            <li><a href="inicio.html">Inicio</a></li><li><a href="catalogo.php">Catálogo</a></li>
            <li><a href="reservacion.php">Reservación</a></li><li><a href="mis-reservas.php">Mis reservas</a></li>
            <li><a href="app/views/cerrar_sesion.php" class="btn btn-sesion">Cerrar sesión</a></li>
        </ul></nav>
    </div></header>
    <main class="contenido">
        <div class="submenu-reservas"><a href="reservacion.php">Nueva reservación</a><a href="mis-reservas.php" class="activo">Mis reservas</a></div>
        <h2 class="titulo-seccion">Cancelar reservación RT-<?php echo (int) $idReserva; ?></h2>
        <p class="texto-seccion">Revise los datos antes de confirmar la cancelación.</p>
        <?php reserva_mostrar_flash(); ?>
        <div class="reserva-grid">
            <form class="tarjeta" method="post" action="cancelar-reserva.php">
                <?php echo reserva_csrf_campo(); ?>
                <input type="hidden" name="id_reserva" value="<?php echo (int) $idReserva; ?>">
                <h3>Motivo de la cancelación</h3>
                <div class="campo"><label for="motivo">Motivo</label>
                    <select id="motivo" name="motivo" required>
                        <option value="">Seleccione un motivo</option>
                        <option value="planes">Cambié mis planes de viaje</option>
                        <option value="precio">Encontré un mejor precio</option>
                        <option value="vehiculo">Necesito otro tipo de vehículo</option>
                        <option value="otro">Otro</option>
                    </select></div>
                <div class="campo"><label for="comentario">Comentario (opcional)</label>
                    <textarea id="comentario" name="comentario" rows="4" maxlength="500"></textarea></div>
                <div class="aviso"><strong>Importante:</strong> al confirmar, la reservación cambiará su estado a cancelada y las fechas quedarán disponibles para otros clientes.</div>
                <div class="botones">
                    <a href="mis-reservas.php" class="btn btn-secundario">Volver</a>
                    <button type="submit" class="btn btn-peligro" onclick="return confirm('¿Está seguro de cancelar esta reservación?');">Confirmar cancelación</button>
                </div>
            </form>
            <aside class="tarjeta resumen"><h3>Datos de la reservación</h3>
                <ul class="lista-resumen">
                    <li><span>Vehículo</span><span><?php echo reserva_e($reserva["vehiculo"]); ?></span></li>
                    <li><span>Retiro</span><span><?php echo reserva_e($reserva["fecha_inicio"]); ?></span></li>
                    <li><span>Devolución</span><span><?php echo reserva_e($reserva["fecha_fin"]); ?></span></li>
                    <li><span>Estado</span><span><?php echo reserva_e(ucfirst($reserva["estado"])); ?></span></li>
                </ul>
                <div class="total"><span>Total</span><span>₡<?php echo number_format((float) $reserva["precio_total"], 0, ",", "."); ?></span></div>
            </aside>
        </div>
    </main>
    <footer class="site-footer"><div class="container-inner"><p>© 2026 Ruta Tica</p></div></footer>
</div>
</body>
</html>
