<?php
require_once "auth.php";
csrf_validar();

$estados = ["pendiente", "pagado", "reembolsado"];
$metodos = ["efectivo", "tarjeta", "transferencia"];
$accion = $_POST["accion"] ?? "";

if ($accion === "crear") {
    $id_reserva = (int) ($_POST["id_reserva"] ?? 0);
    $monto = $_POST["monto"] ?? "";
    $metodo = $_POST["metodo_pago"] ?? "";
    $estado = $_POST["estado"] ?? "";

    $stmt = $conexion->prepare("SELECT id_reserva FROM reservas WHERE id_reserva = ?");
    $stmt->bind_param("i", $id_reserva);
    $stmt->execute();
    $existe = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    if (!$existe || !is_numeric($monto) || (float) $monto <= 0
        || !in_array($metodo, $metodos, true) || !in_array($estado, $estados, true)) {
        flash("error", "Datos del pago no válidos.");
        redirigir("pagos.php");
    }
    $monto = (float) $monto;
    $stmt = $conexion->prepare("INSERT INTO pagos (id_reserva, monto, metodo_pago, estado) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idss", $id_reserva, $monto, $metodo, $estado);
    $stmt->execute();
    flash("exito", "Pago registrado.");
    redirigir("pagos.php");
}

$id = (int) ($_POST["id"] ?? 0);

if ($accion === "estado") {
    $estado = $_POST["estado"] ?? "";
    if (!in_array($estado, $estados, true)) {
        flash("error", "Estado no válido.");
        redirigir("pagos.php");
    }
    $stmt = $conexion->prepare("UPDATE pagos SET estado = ? WHERE id_pago = ?");
    $stmt->bind_param("si", $estado, $id);
    $stmt->execute();
    flash("exito", "Estado del pago actualizado.");
    redirigir("pagos.php");
}

if ($accion === "eliminar") {
    $stmt = $conexion->prepare("DELETE FROM pagos WHERE id_pago = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    flash("exito", "Pago eliminado.");
    redirigir("pagos.php");
}

flash("error", "Acción no válida.");
redirigir("pagos.php");
