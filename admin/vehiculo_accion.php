<?php
// Activar/desactivar o eliminar un vehículo.
require_once "auth.php";
csrf_validar();

$id = (int) ($_POST["id"] ?? 0);
$accion = $_POST["accion"] ?? "";

$stmt = $conexion->prepare("SELECT marca, modelo, anio, activo FROM vehiculos WHERE id_vehiculo = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$v = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$v) {
    flash("error", "El vehículo no existe.");
    redirigir("vehiculos.php");
}

if ($accion === "alternar") {
    $nuevo = $v["activo"] ? 0 : 1;
    $stmt = $conexion->prepare("UPDATE vehiculos SET activo = ? WHERE id_vehiculo = ?");
    $stmt->bind_param("ii", $nuevo, $id);
    $stmt->execute();
    flash("exito", $nuevo ? "Vehículo activado." : "Vehículo desactivado: ya no aparece en el catálogo.");
    redirigir("vehiculos.php");
}

if ($accion === "eliminar") {
    // Las reservas guardan el nombre del vehículo como texto ("Marca Modelo Año").
    // Si ya tiene reservas no se borra, para conservar el historial: se desactiva.
    $nombre = $v["marca"] . " " . $v["modelo"] . " " . $v["anio"];
    $stmt = $conexion->prepare("SELECT COUNT(*) AS total FROM reservas WHERE vehiculo = ?");
    $stmt->bind_param("s", $nombre);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_assoc()["total"];
    $stmt->close();

    if ($total > 0) {
        $stmt = $conexion->prepare("UPDATE vehiculos SET activo = 0 WHERE id_vehiculo = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        flash("error", "No se puede eliminar: tiene $total reserva(s) asociada(s). Se desactivó en su lugar.");
        redirigir("vehiculos.php");
    }

    $stmt = $conexion->prepare("DELETE FROM vehiculos WHERE id_vehiculo = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    flash("exito", "Vehículo eliminado.");
    redirigir("vehiculos.php");
}

flash("error", "Acción no válida.");
redirigir("vehiculos.php");
