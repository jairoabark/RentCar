<?php
require_once __DIR__ . "/reservas_common.php";
reserva_cliente();
header("Content-Type: application/json; charset=UTF-8");

$idVehiculo = (int) ($_GET["id_vehiculo"] ?? 0);
$inicio = trim($_GET["fecha_inicio"] ?? "");
$fin = trim($_GET["fecha_fin"] ?? "");
$excluirId = (int) ($_GET["id_reserva"] ?? 0);

$error = reserva_validar_fechas($inicio, $fin);
if ($idVehiculo < 1 || $error !== "") {
    http_response_code(400);
    echo json_encode(["disponible" => false, "mensaje" => $error !== "" ? $error : "Seleccione un vehículo."]);
    exit;
}

$stmt = $conexion->prepare(
    "SELECT marca, modelo, anio FROM vehiculos WHERE id_vehiculo = ? AND activo = 1"
);
$stmt->bind_param("i", $idVehiculo);
$stmt->execute();
$v = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$v) {
    http_response_code(404);
    echo json_encode(["disponible" => false, "mensaje" => "El vehículo no existe o está inactivo."]);
    exit;
}

$nombre = $v["marca"] . " " . $v["modelo"] . " " . $v["anio"];
$disponible = reserva_disponible($conexion, $idVehiculo, $nombre, $inicio, $fin, $excluirId);
echo json_encode([
    "disponible" => $disponible,
    "mensaje" => $disponible
        ? "El vehículo está disponible para las fechas seleccionadas."
        : "El vehículo ya tiene una reservación en esas fechas."
]);
