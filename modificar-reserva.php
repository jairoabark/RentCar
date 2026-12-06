<?php
require_once __DIR__ . "/reservas_common.php";
reserva_cliente();

$idReserva = (int) ($_GET["id"] ?? $_POST["id_reserva"] ?? 0);
$stmt = $conexion->prepare(
    "SELECT * FROM reservas WHERE id_reserva = ? AND id_usuario = ?"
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
    reserva_flash("error", "Esta reservación ya no se puede modificar.");
    reserva_redirigir("mis-reservas.php");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    reserva_csrf_validar();
    $idVehiculo = (int) ($_POST["id_vehiculo"] ?? 0);
    $inicio = trim($_POST["fecha_inicio"] ?? "");
    $fin = trim($_POST["fecha_fin"] ?? "");
    $lugarEntrega = trim($_POST["lugar_entrega"] ?? "");
    $lugarDevolucion = trim($_POST["lugar_devolucion"] ?? "");
    $horaRetiro = trim($_POST["hora_retiro"] ?? "");
    $seguro = $_POST["seguro"] ?? "basico";

    $error = reserva_validar_fechas($inicio, $fin);
    if ($idVehiculo < 1 || !in_array($seguro, ["basico", "completo"], true) ||
        !in_array($lugarEntrega, ["Aeropuerto Juan Santamaría", "San José Centro", "Aeropuerto de Liberia"], true) ||
        !in_array($lugarDevolucion, ["Aeropuerto Juan Santamaría", "San José Centro", "Aeropuerto de Liberia"], true) ||
        !preg_match('/^(?:[01]\\d|2[0-3]):[0-5]\\d$/', $horaRetiro)) {
        $error = "Revise los datos ingresados.";
    }

    if ($error !== "") {
        reserva_flash("error", $error);
        reserva_redirigir("modificar-reserva.php?id=" . $idReserva);
    }

    $conexion->begin_transaction();
    try {
        $stmt = $conexion->prepare(
            "SELECT id_vehiculo, marca, modelo, anio, precio_dia
             FROM vehiculos WHERE id_vehiculo = ? AND activo = 1 FOR UPDATE"
        );
        $stmt->bind_param("i", $idVehiculo);
        $stmt->execute();
        $v = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$v) {
            throw new RuntimeException("El vehículo seleccionado no está disponible.");
        }
        $nombreVehiculo = $v["marca"] . " " . $v["modelo"] . " " . $v["anio"];

        if (!reserva_disponible($conexion, $idVehiculo, $nombreVehiculo, $inicio, $fin, $idReserva)) {
            throw new RuntimeException("El vehículo ya está reservado en esas fechas.");
        }

        $dias = reserva_dias($inicio, $fin);
        $precioSeguroDia = $seguro === "completo" ? 12000 : 6000;
        $total = round(((float) $v["precio_dia"] + $precioSeguroDia) * $dias * 1.13, 2);

        $stmt = $conexion->prepare(
            "UPDATE reservas
             SET id_vehiculo=?, vehiculo=?, fecha_inicio=?, fecha_fin=?, lugar_entrega=?,
                 lugar_devolucion=?, hora_retiro=?, seguro=?, precio_total=?
             WHERE id_reserva=? AND id_usuario=?"
        );
        $stmt->bind_param(
            "isssssssdii",
            $idVehiculo, $nombreVehiculo, $inicio, $fin, $lugarEntrega,
            $lugarDevolucion, $horaRetiro, $seguro, $total, $idReserva, $_SESSION["id_usuario"]
        );
        $stmt->execute();
        $stmt->close();
        $conexion->commit();

        reserva_flash("exito", "La reservación RT-" . $idReserva . " se actualizó correctamente.");
        reserva_redirigir("mis-reservas.php");
    } catch (Throwable $e) {
        $conexion->rollback();
        reserva_flash("error", $e instanceof RuntimeException ? $e->getMessage() : "No se pudieron guardar los cambios.");
        reserva_redirigir("modificar-reserva.php?id=" . $idReserva);
    }
}

$vehiculos = $conexion->query(
    "SELECT id_vehiculo, marca, modelo, anio, precio_dia FROM vehiculos WHERE activo = 1 ORDER BY marca, modelo"
);
$actualIdVehiculo = (int) ($reserva["id_vehiculo"] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar reservación - Ruta Tica Rent a Car</title>
    <link rel="stylesheet" href="public/css/diseno.css">
    <link rel="stylesheet" href="public/css/reservacion.css">
</head>
<body>
<div class="container">
    <header class="site-header"><div class="container-inner header-inner">
        <h1 class="logo">Ruta Tica Rent a Car</h1>
        <nav class="main-nav"><ul>
            <li><a href="inicio.html">Inicio</a></li><li><a href="catalogo.php">Catálogo</a></li>
            <li><a href="reservacion.php">Reservación</a></li>
            <li><a href="mis-reservas.php">Mis reservas</a></li>
            <li><a href="app/views/cerrar_sesion.php" class="btn btn-sesion">Cerrar sesión</a></li>
        </ul></nav>
    </div></header>
    <main class="contenido">
        <div class="submenu-reservas"><a href="reservacion.php">Nueva reservación</a><a href="mis-reservas.php" class="activo">Mis reservas</a></div>
        <h2 class="titulo-seccion">Modificar reservación RT-<?php echo (int) $idReserva; ?></h2>
        <p class="texto-seccion">Actualice los datos y guarde los cambios.</p>
        <?php reserva_mostrar_flash(); ?>

        <div class="reserva-grid">
            <form id="form-reserva" class="tarjeta" method="post" action="modificar-reserva.php" data-id-reserva="<?php echo (int) $idReserva; ?>">
                <?php echo reserva_csrf_campo(); ?>
                <input type="hidden" name="id_reserva" value="<?php echo (int) $idReserva; ?>">
                <div class="campo"><label for="vehiculo">Vehículo</label>
                    <select id="vehiculo" name="id_vehiculo" required>
                        <?php while ($v = $vehiculos->fetch_assoc()):
                            $nombre = $v["marca"] . " " . $v["modelo"] . " " . $v["anio"]; ?>
                            <option value="<?php echo (int) $v["id_vehiculo"]; ?>"
                                data-nombre="<?php echo reserva_e($nombre); ?>"
                                data-precio="<?php echo reserva_e($v["precio_dia"]); ?>"
                                <?php echo $actualIdVehiculo === (int) $v["id_vehiculo"] ? "selected" : ""; ?>>
                                <?php echo reserva_e($nombre); ?> - ₡<?php echo number_format((float) $v["precio_dia"], 0, ",", "."); ?>/día
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="fila-campos">
                    <div class="campo"><label for="fecha-inicio">Fecha de retiro</label>
                        <input type="date" id="fecha-inicio" name="fecha_inicio" value="<?php echo reserva_e($reserva["fecha_inicio"]); ?>" required></div>
                    <div class="campo"><label for="fecha-fin">Fecha de devolución</label>
                        <input type="date" id="fecha-fin" name="fecha_fin" value="<?php echo reserva_e($reserva["fecha_fin"]); ?>" required></div>
                </div>
                <div class="fila-campos">
                    <div class="campo"><label for="sede-retiro">Lugar de retiro</label>
                        <select id="sede-retiro" name="lugar_entrega" required>
                            <?php foreach (["Aeropuerto Juan Santamaría", "San José Centro", "Aeropuerto de Liberia"] as $l): ?>
                                <option value="<?php echo reserva_e($l); ?>" <?php echo $reserva["lugar_entrega"] === $l ? "selected" : ""; ?>><?php echo reserva_e($l); ?></option>
                            <?php endforeach; ?>
                        </select></div>
                    <div class="campo"><label for="hora-retiro">Hora de retiro</label>
                        <input type="time" id="hora-retiro" name="hora_retiro" value="<?php echo reserva_e($reserva["hora_retiro"] ?? "09:00:00"); ?>" required></div>
                </div>
                <div class="campo"><label for="sede-devolucion">Lugar de devolución</label>
                    <select id="sede-devolucion" name="lugar_devolucion" required>
                        <?php foreach (["Aeropuerto Juan Santamaría", "San José Centro", "Aeropuerto de Liberia"] as $l): ?>
                            <option value="<?php echo reserva_e($l); ?>" <?php echo $reserva["lugar_devolucion"] === $l ? "selected" : ""; ?>><?php echo reserva_e($l); ?></option>
                        <?php endforeach; ?>
                    </select></div>
                <fieldset class="seguros"><legend>Seguro</legend>
                    <label class="opcion-seguro"><input type="radio" name="seguro" value="basico" data-precio="6000" <?php echo ($reserva["seguro"] ?? "basico") === "basico" ? "checked" : ""; ?>><span><strong>Básico - ₡6 000/día</strong><small>Cubre daños a terceros.</small></span></label>
                    <label class="opcion-seguro"><input type="radio" name="seguro" value="completo" data-precio="12000" <?php echo ($reserva["seguro"] ?? "") === "completo" ? "checked" : ""; ?>><span><strong>Completo - ₡12 000/día</strong><small>Cubre daños a terceros, al vehículo y robo.</small></span></label>
                </fieldset>
                <div id="mensaje" class="mensaje" aria-live="polite"></div>
                <div class="botones">
                    <a href="mis-reservas.php" class="btn btn-secundario">Volver</a>
                    <button type="button" id="btn-disponibilidad" class="btn btn-secundario">Consultar disponibilidad</button>
                    <button type="submit" class="btn btn-principal">Guardar cambios</button>
                </div>
            </form>
            <aside class="tarjeta resumen"><h3>Resumen actualizado</h3>
                <ul class="lista-resumen">
                    <li><span>Vehículo</span><span id="res-vehiculo">-</span></li>
                    <li><span>Retiro</span><span id="res-inicio">-</span></li>
                    <li><span>Devolución</span><span id="res-fin">-</span></li>
                    <li><span>Días</span><span id="res-dias">0</span></li>
                </ul>
                <ul class="lista-resumen">
                    <li><span>Alquiler</span><span id="res-alquiler">₡0</span></li>
                    <li><span>Seguro</span><span id="res-seguro">₡0</span></li>
                    <li><span>Subtotal</span><span id="res-subtotal">₡0</span></li>
                    <li><span>IVA (13%)</span><span id="res-iva">₡0</span></li>
                </ul>
                <div class="total"><span>Total</span><span id="res-total">₡0</span></div>
            </aside>
        </div>
    </main>
    <footer class="site-footer"><div class="container-inner"><p>© 2026 Ruta Tica</p></div></footer>
</div>
<script src="public/js/reservacion.js"></script>
</body>
</html>
