<?php
require_once __DIR__ . "/reservas_common.php";
reserva_cliente();
reserva_csrf_validar();

$idVehiculo = (int) ($_POST["id_vehiculo"] ?? 0);
$inicio = trim($_POST["fecha_inicio"] ?? "");
$fin = trim($_POST["fecha_fin"] ?? "");
$lugarEntrega = trim($_POST["lugar_entrega"] ?? "");
$lugarDevolucion = trim($_POST["lugar_devolucion"] ?? "");
$horaRetiro = trim($_POST["hora_retiro"] ?? "");
$seguro = $_POST["seguro"] ?? "basico";

$error = reserva_validar_fechas($inicio, $fin);
if ($idVehiculo < 1) {
    $error = "Debe seleccionar un vehículo.";
} elseif (!in_array($seguro, ["basico", "completo"], true)) {
    $error = "El tipo de seguro seleccionado no es válido.";
} elseif (
    !in_array($lugarEntrega, ["Aeropuerto Juan Santamaría", "San José Centro", "Aeropuerto de Liberia"], true) ||
    !in_array($lugarDevolucion, ["Aeropuerto Juan Santamaría", "San José Centro", "Aeropuerto de Liberia"], true) ||
    !preg_match('/^(?:[01]\\d|2[0-3]):[0-5]\\d$/', $horaRetiro)
) {
    $error = "El lugar o la hora de retiro/devolución no son válidos.";
}

if ($error !== "") {
    reserva_flash("error", $error);
    reserva_redirigir("reservacion.php");
}

$dias = reserva_dias($inicio, $fin);
$conexion->begin_transaction();

try {
    // Bloquea el vehículo durante la validación para evitar dos reservas simultáneas.
    $stmt = $conexion->prepare(
        "SELECT id_vehiculo, marca, modelo, anio, precio_dia
         FROM vehiculos WHERE id_vehiculo = ? AND activo = 1 FOR UPDATE"
    );
    $stmt->bind_param("i", $idVehiculo);
    $stmt->execute();
    $vehiculo = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$vehiculo) {
        throw new RuntimeException("El vehículo seleccionado no está disponible.");
    }

    $nombreVehiculo = $vehiculo["marca"] . " " . $vehiculo["modelo"] . " " . $vehiculo["anio"];

    if (!reserva_disponible($conexion, $idVehiculo, $nombreVehiculo, $inicio, $fin)) {
        throw new RuntimeException("El vehículo ya tiene una reservación en esas fechas. Seleccione otras fechas.");
    }

    $precioSeguroDia = $seguro === "completo" ? 12000 : 6000;
    $subtotal = ((float) $vehiculo["precio_dia"] + $precioSeguroDia) * $dias;
    $total = round($subtotal * 1.13, 2);

    $stmt = $conexion->prepare(
        "INSERT INTO reservas
         (id_usuario, id_vehiculo, vehiculo, fecha_inicio, fecha_fin, lugar_entrega,
          lugar_devolucion, hora_retiro, seguro, estado, precio_total)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pendiente', ?)"
    );
    $stmt->bind_param(
        "iisssssssd",
        $_SESSION["id_usuario"], $idVehiculo, $nombreVehiculo, $inicio, $fin,
        $lugarEntrega, $lugarDevolucion, $horaRetiro, $seguro, $total
    );
    $stmt->execute();
    $idReserva = (int) $conexion->insert_id;
    $stmt->close();
    $conexion->commit();

    $correoEnviado = reserva_enviar_correo(
        $_SESSION["correo"],
        $_SESSION["nombre"],
        $idReserva,
        $nombreVehiculo,
        $inicio,
        $fin,
        $total
    );

    if ($correoEnviado) {
        reserva_flash("exito", "Reservación RT-" . $idReserva . " registrada correctamente. Se envió la confirmación a su correo.");
    } else {
        reserva_flash("exito", "Reservación RT-" . $idReserva . " registrada correctamente. El correo no pudo enviarse; revise la configuración de correo de PHP.");
    }
    reserva_redirigir("mis-reservas.php");
} catch (Throwable $e) {
    $conexion->rollback();
    reserva_flash("error", $e instanceof RuntimeException ? $e->getMessage() : "No se pudo registrar la reservación. Inténtelo nuevamente.");
    reserva_redirigir("reservacion.php");
}
