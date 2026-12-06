<?php
require_once "auth.php";
require_once "layout.php";

$categorias = ["Economico" => "Económico", "Sedan" => "Sedán", "SUV" => "SUV", "Pickup" => "Pick-up", "Microbus" => "Microbús"];
$combustibles = ["Gasolina" => "Gasolina", "Diesel" => "Diésel", "Hibrido" => "Híbrido", "Electrico" => "Eléctrico"];

$id = (int) ($_GET["id"] ?? 0);
$v = [
    "marca" => "", "modelo" => "", "anio" => date("Y"), "categoria" => "Economico",
    "transmision" => "Automatica", "capacidad" => 5, "combustible" => "Gasolina",
    "precio_dia" => "", "imagen_url" => "", "activo" => 1,
];

if ($id > 0) {
    $stmt = $conexion->prepare("SELECT * FROM vehiculos WHERE id_vehiculo = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $fila = $stmt->get_result()->fetch_assoc();
    if (!$fila) {
        flash("error", "El vehículo no existe.");
        redirigir("vehiculos.php");
    }
    $v = $fila;
}

// Si la validación falló, se reponen los datos escritos
if (!empty($_SESSION["form_vehiculo"])) {
    $v = array_merge($v, $_SESSION["form_vehiculo"]);
    unset($_SESSION["form_vehiculo"]);
}

$editando = $id > 0;
admin_inicio(
    $editando ? "Modificar vehículo" : "Registrar vehículo",
    "Complete los datos del vehículo.",
    "vehiculos"
);
?>
<section class="seccion-informacion">
    <form method="post" action="vehiculo_guardar.php" class="formulario">
        <?php echo csrf_campo(); ?>
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <div class="campo"><label>Marca *</label>
            <input type="text" name="marca" maxlength="50" required value="<?php echo e($v["marca"]); ?>"></div>
        <div class="campo"><label>Modelo *</label>
            <input type="text" name="modelo" maxlength="50" required value="<?php echo e($v["modelo"]); ?>"></div>
        <div class="campo"><label>Año *</label>
            <input type="number" name="anio" min="1990" max="<?php echo date("Y") + 1; ?>" required value="<?php echo e($v["anio"]); ?>"></div>
        <div class="campo"><label>Categoría *</label>
            <select name="categoria" required>
                <?php foreach ($categorias as $k => $t): ?>
                    <option value="<?php echo $k; ?>"<?php echo $v["categoria"] === $k ? " selected" : ""; ?>><?php echo $t; ?></option>
                <?php endforeach; ?></select></div>
        <div class="campo"><label>Transmisión *</label>
            <select name="transmision" required>
                <option value="Automatica"<?php echo $v["transmision"] === "Automatica" ? " selected" : ""; ?>>Automática</option>
                <option value="Manual"<?php echo $v["transmision"] === "Manual" ? " selected" : ""; ?>>Manual</option></select></div>
        <div class="campo"><label>Capacidad (pasajeros) *</label>
            <input type="number" name="capacidad" min="1" max="30" required value="<?php echo e($v["capacidad"]); ?>"></div>
        <div class="campo"><label>Combustible *</label>
            <select name="combustible" required>
                <?php foreach ($combustibles as $k => $t): ?>
                    <option value="<?php echo $k; ?>"<?php echo $v["combustible"] === $k ? " selected" : ""; ?>><?php echo $t; ?></option>
                <?php endforeach; ?></select></div>
        <div class="campo"><label>Precio por día (₡) *</label>
            <input type="number" name="precio_dia" min="1" step="0.01" required value="<?php echo e($v["precio_dia"]); ?>"></div>
        <div class="campo completo"><label>URL de la imagen</label>
            <input type="url" name="imagen_url" maxlength="500" placeholder="https://..." value="<?php echo e($v["imagen_url"]); ?>"></div>
        <div class="campo"><label>Estado</label>
            <select name="activo">
                <option value="1"<?php echo (int) $v["activo"] === 1 ? " selected" : ""; ?>>Activo (visible en el catálogo)</option>
                <option value="0"<?php echo (int) $v["activo"] === 0 ? " selected" : ""; ?>>Inactivo (oculto)</option></select></div>

        <div class="campo completo acciones">
            <button type="submit" class="btn-admin exito"><?php echo $editando ? "Guardar cambios" : "Registrar vehículo"; ?></button>
            <a class="btn-admin secundario" href="vehiculos.php">Cancelar</a>
        </div>
    </form>
</section>
<?php admin_fin("Gestión de vehículos"); ?>
