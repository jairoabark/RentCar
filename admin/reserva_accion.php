<?php
require_once "auth.php";
csrf_validar();

$id = (int) ($_POST["id"] ?? 0);
$accion = $_POST["accion"] ?? "";

if ($accion === "estado") {
    $estado = $_POST["estado"] ?? "";
    if (!in_array($estado, ["pendiente", "confirmada", "cancelada", "finalizada"], true)) {
        flash("error", "Estado no válido.");
        redirigir("reservas.php");
    }
    $stmt = $conexion->prepare("UPDATE reservas SET estado = ? WHERE id_reserva = ?");
    $stmt->bind_param("si", $estado, $id);
    $stmt->execute();
    flash("exito", "Estado de la reserva actualizado.");
    redirigir("reservas.php");
}

if ($accion === "eliminar") {
    // pagos tiene FK a reservas: si hay pagos asociados no se borra
    $stmt = $conexion->prepare("SELECT COUNT(*) AS t FROM pagos WHERE id_reserva = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_assoc()["t"];
    $stmt->close();

    if ($total > 0) {
        flash("error", "No se puede eliminar: la reserva tiene $total pago(s). Cámbiela a «cancelada» en su lugar.");
        redirigir("reservas.php");
    }
    $stmt = $conexion->prepare("DELETE FROM reservas WHERE id_reserva = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    flash("exito", "Reserva eliminada.");
    redirigir("reservas.php");
}

flash("error", "Acción no válida.");
redirigir("reservas.php");
