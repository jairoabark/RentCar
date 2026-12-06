<?php
require_once "auth.php";
csrf_validar();

$categorias = ["Economico", "Sedan", "SUV", "Pickup", "Microbus"];
$combustibles = ["Gasolina", "Diesel", "Hibrido", "Electrico"];

$id = (int) ($_POST["id"] ?? 0);
$d = [
    "marca" => trim($_POST["marca"] ?? ""),
    "modelo" => trim($_POST["modelo"] ?? ""),
    "anio" => (int) ($_POST["anio"] ?? 0),
    "categoria" => $_POST["categoria"] ?? "",
    "transmision" => $_POST["transmision"] ?? "",
    "capacidad" => (int) ($_POST["capacidad"] ?? 0),
    "combustible" => $_POST["combustible"] ?? "",
    "precio_dia" => $_POST["precio_dia"] ?? "",
    "imagen_url" => trim($_POST["imagen_url"] ?? ""),
    "activo" => ($_POST["activo"] ?? "1") === "0" ? 0 : 1,
];

$volver = "vehiculo_form.php" . ($id > 0 ? "?id=" . $id : "");
$error = "";

if ($d["marca"] === "" || $d["modelo"] === "") {
    $error = "La marca y el modelo son obligatorios.";
} elseif ($d["anio"] < 1990 || $d["anio"] > (int) date("Y") + 1) {
    $error = "El año no es válido.";
} elseif (!in_array($d["categoria"], $categorias, true)) {
    $error = "La categoría no es válida.";
} elseif (!in_array($d["transmision"], ["Manual", "Automatica"], true)) {
    $error = "La transmisión no es válida.";
} elseif (!in_array($d["combustible"], $combustibles, true)) {
    $error = "El combustible no es válido.";
} elseif ($d["capacidad"] < 1 || $d["capacidad"] > 30) {
    $error = "La capacidad debe estar entre 1 y 30.";
} elseif (!is_numeric($d["precio_dia"]) || (float) $d["precio_dia"] <= 0) {
    $error = "El precio por día debe ser mayor que cero.";
} elseif ($d["imagen_url"] !== "" && !preg_match('#^https?://#i', $d["imagen_url"])) {
    // Solo http(s): evita esquemas como javascript: en el atributo src
    $error = "La URL de la imagen debe comenzar con http:// o https://.";
}

if ($error !== "") {
    $_SESSION["form_vehiculo"] = $d;
    flash("error", $error);
    redirigir($volver);
}

$precio = (float) $d["precio_dia"];
$imagen = $d["imagen_url"] === "" ? null : $d["imagen_url"];

if ($id > 0) {
    $stmt = $conexion->prepare(
        "UPDATE vehiculos SET marca=?, modelo=?, anio=?, categoria=?, transmision=?,
         capacidad=?, combustible=?, precio_dia=?, imagen_url=?, activo=? WHERE id_vehiculo=?"
    );
    $stmt->bind_param(
        "ssissisdsii",
        $d["marca"], $d["modelo"], $d["anio"], $d["categoria"], $d["transmision"],
        $d["capacidad"], $d["combustible"], $precio, $imagen, $d["activo"], $id
    );
    $mensaje = "Vehículo actualizado correctamente.";
} else {
    $stmt = $conexion->prepare(
        "INSERT INTO vehiculos (marca, modelo, anio, categoria, transmision, capacidad,
         combustible, precio_dia, imagen_url, activo) VALUES (?,?,?,?,?,?,?,?,?,?)"
    );
    $stmt->bind_param(
        "ssissisdsi",
        $d["marca"], $d["modelo"], $d["anio"], $d["categoria"], $d["transmision"],
        $d["capacidad"], $d["combustible"], $precio, $imagen, $d["activo"]
    );
    $mensaje = "Vehículo registrado correctamente.";
}

if ($stmt->execute()) {
    flash("exito", $mensaje);
    redirigir("vehiculos.php");
}

$_SESSION["form_vehiculo"] = $d;
flash("error", "No se pudo guardar el vehículo.");
redirigir($volver);
