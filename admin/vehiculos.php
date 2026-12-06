<?php
require_once "auth.php";
require_once "layout.php";

$categorias = ["Economico" => "Económico", "Sedan" => "Sedán", "SUV" => "SUV", "Pickup" => "Pick-up", "Microbus" => "Microbús"];
$transmisiones = ["Manual" => "Manual", "Automatica" => "Automática"];

// ---- Filtros (GET) ----
$f_cat = $_GET["categoria"] ?? "";
$f_trans = $_GET["transmision"] ?? "";
$f_min = ($_GET["precio_min"] ?? "") !== "" ? (float) $_GET["precio_min"] : null;
$f_max = ($_GET["precio_max"] ?? "") !== "" ? (float) $_GET["precio_max"] : null;
$f_estado = $_GET["estado"] ?? "";
$f_q = trim($_GET["q"] ?? "");

$where = [];
$tipos = "";
$params = [];

if (isset($categorias[$f_cat])) { $where[] = "categoria = ?"; $tipos .= "s"; $params[] = $f_cat; }
if (isset($transmisiones[$f_trans])) { $where[] = "transmision = ?"; $tipos .= "s"; $params[] = $f_trans; }
if ($f_min !== null) { $where[] = "precio_dia >= ?"; $tipos .= "d"; $params[] = $f_min; }
if ($f_max !== null) { $where[] = "precio_dia <= ?"; $tipos .= "d"; $params[] = $f_max; }
if ($f_estado === "1" || $f_estado === "0") { $where[] = "activo = ?"; $tipos .= "i"; $params[] = (int) $f_estado; }
if ($f_q !== "") {
    $where[] = "CONCAT(marca, ' ', modelo) LIKE ?";
    $tipos .= "s";
    $params[] = "%" . $f_q . "%";
}

$sql = "SELECT * FROM vehiculos" . ($where ? " WHERE " . implode(" AND ", $where) : "") . " ORDER BY id_vehiculo DESC";
$stmt = $conexion->prepare($sql);
if ($params) { $stmt->bind_param($tipos, ...$params); }
$stmt->execute();
$resultado = $stmt->get_result();

admin_inicio("Gestión de vehículos", "Catálogo de la flota: registrar, modificar, desactivar y eliminar.", "vehiculos");
?>
<section class="seccion-informacion">
    <h2>Vehículos</h2>

    <form method="get" class="barra-filtros">
        <div class="campo"><label>Buscar</label>
            <input type="text" name="q" value="<?php echo e($f_q); ?>" placeholder="Marca o modelo"></div>
        <div class="campo"><label>Categoría</label>
            <select name="categoria"><option value="">Todas</option>
                <?php foreach ($categorias as $v => $t): ?>
                    <option value="<?php echo $v; ?>"<?php echo $f_cat === $v ? " selected" : ""; ?>><?php echo $t; ?></option>
                <?php endforeach; ?></select></div>
        <div class="campo"><label>Transmisión</label>
            <select name="transmision"><option value="">Todas</option>
                <?php foreach ($transmisiones as $v => $t): ?>
                    <option value="<?php echo $v; ?>"<?php echo $f_trans === $v ? " selected" : ""; ?>><?php echo $t; ?></option>
                <?php endforeach; ?></select></div>
        <div class="campo"><label>Precio mín.</label>
            <input type="number" min="0" name="precio_min" value="<?php echo $f_min !== null ? e($f_min) : ""; ?>"></div>
        <div class="campo"><label>Precio máx.</label>
            <input type="number" min="0" name="precio_max" value="<?php echo $f_max !== null ? e($f_max) : ""; ?>"></div>
        <div class="campo"><label>Estado</label>
            <select name="estado"><option value="">Todos</option>
                <option value="1"<?php echo $f_estado === "1" ? " selected" : ""; ?>>Activos</option>
                <option value="0"<?php echo $f_estado === "0" ? " selected" : ""; ?>>Inactivos</option></select></div>
        <button class="btn-admin" type="submit">Filtrar</button>
        <a class="btn-admin secundario" href="vehiculos.php">Limpiar</a>
        <a class="btn-admin exito" href="vehiculo_form.php">+ Registrar vehículo</a>
    </form>

    <p>Vehículos encontrados: <strong><?php echo $resultado->num_rows; ?></strong></p>

    <div class="tabla-contenedor">
        <table>
            <thead><tr>
                <th>ID</th><th>Foto</th><th>Vehículo</th><th>Año</th><th>Categoría</th>
                <th>Transmisión</th><th>Precio/día</th><th>Estado</th><th>Acciones</th>
            </tr></thead>
            <tbody>
            <?php if ($resultado->num_rows === 0): ?>
                <tr><td colspan="9">No hay vehículos con esos criterios.</td></tr>
            <?php endif; ?>
            <?php while ($v = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo e($v["id_vehiculo"]); ?></td>
                    <td><?php if ($v["imagen_url"]): ?><img class="miniatura" src="<?php echo e($v["imagen_url"]); ?>" alt=""><?php endif; ?></td>
                    <td><?php echo e($v["marca"] . " " . $v["modelo"]); ?></td>
                    <td><?php echo e($v["anio"]); ?></td>
                    <td><?php echo e($categorias[$v["categoria"]] ?? $v["categoria"]); ?></td>
                    <td><?php echo e($transmisiones[$v["transmision"]] ?? $v["transmision"]); ?></td>
                    <td><?php echo dinero($v["precio_dia"]); ?></td>
                    <td><span class="etiqueta <?php echo $v["activo"] ? "activo" : "inactivo"; ?>"><?php echo $v["activo"] ? "Activo" : "Inactivo"; ?></span></td>
                    <td class="acciones">
                        <a class="btn-admin pequeno" href="vehiculo_form.php?id=<?php echo (int) $v["id_vehiculo"]; ?>">Editar</a>
                        <form method="post" action="vehiculo_accion.php">
                            <?php echo csrf_campo(); ?>
                            <input type="hidden" name="id" value="<?php echo (int) $v["id_vehiculo"]; ?>">
                            <button class="btn-admin pequeno secundario" name="accion" value="alternar" type="submit">
                                <?php echo $v["activo"] ? "Desactivar" : "Activar"; ?>
                            </button>
                            <button class="btn-admin pequeno peligro" name="accion" value="eliminar" type="submit"
                                    onclick="return confirm('¿Eliminar este vehículo definitivamente?');">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_fin("Gestión de vehículos"); ?>
