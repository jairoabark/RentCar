<?php
require_once "auth.php";
require_once "layout.php";

$f_q = trim($_GET["q"] ?? "");
$f_rol = $_GET["rol"] ?? "";

$where = [];
$tipos = "";
$params = [];
if ($f_q !== "") {
    $where[] = "(CONCAT(nombre, ' ', apellidos) LIKE ? OR correo LIKE ?)";
    $tipos .= "ss";
    $params[] = "%" . $f_q . "%";
    $params[] = "%" . $f_q . "%";
}
if ($f_rol === "admin" || $f_rol === "cliente") {
    $where[] = "rol = ?";
    $tipos .= "s";
    $params[] = $f_rol;
}

$sql = "SELECT id_usuario, nombre, apellidos, correo, telefono, rol, activo, fecha_registro
        FROM usuarios" . ($where ? " WHERE " . implode(" AND ", $where) : "") . "
        ORDER BY id_usuario DESC";
$stmt = $conexion->prepare($sql);
if ($params) { $stmt->bind_param($tipos, ...$params); }
$stmt->execute();
$resultado = $stmt->get_result();

admin_inicio("Gestión de usuarios", "Administración de los usuarios registrados en el sistema.", "usuarios");
?>
<section class="seccion-informacion">
    <h2>Usuarios del sistema</h2>

    <form method="get" class="barra-filtros">
        <div class="campo"><label>Buscar</label>
            <input type="text" name="q" value="<?php echo e($f_q); ?>" placeholder="Nombre o correo"></div>
        <div class="campo"><label>Rol</label>
            <select name="rol"><option value="">Todos</option>
                <option value="admin"<?php echo $f_rol === "admin" ? " selected" : ""; ?>>Administrador</option>
                <option value="cliente"<?php echo $f_rol === "cliente" ? " selected" : ""; ?>>Cliente</option></select></div>
        <button class="btn-admin" type="submit">Filtrar</button>
        <a class="btn-admin secundario" href="usuarios.php">Limpiar</a>
    </form>

    <p>Total: <strong><?php echo $resultado->num_rows; ?></strong></p>

    <div class="tabla-contenedor">
        <table>
            <thead><tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Rol</th><th>Estado</th><th>Registro</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php if ($resultado->num_rows === 0): ?>
                <tr><td colspan="8">No hay usuarios con esos criterios.</td></tr>
            <?php endif; ?>
            <?php while ($u = $resultado->fetch_assoc()):
                $es_yo = (int) $u["id_usuario"] === (int) $_SESSION["id_usuario"]; ?>
                <tr>
                    <td><?php echo e($u["id_usuario"]); ?></td>
                    <td><?php echo e($u["nombre"] . " " . $u["apellidos"]); ?></td>
                    <td><?php echo e($u["correo"]); ?></td>
                    <td><?php echo e($u["telefono"]); ?></td>
                    <td><?php echo e($u["rol"]); ?></td>
                    <td><span class="etiqueta <?php echo $u["activo"] ? "activo" : "inactivo"; ?>"><?php echo $u["activo"] ? "Activo" : "Inactivo"; ?></span></td>
                    <td><?php echo e($u["fecha_registro"]); ?></td>
                    <td class="acciones">
                        <?php if ($es_yo): ?>
                            <em>(su cuenta)</em>
                        <?php else: ?>
                        <form method="post" action="usuario_accion.php">
                            <?php echo csrf_campo(); ?>
                            <input type="hidden" name="id" value="<?php echo (int) $u["id_usuario"]; ?>">
                            <select name="rol">
                                <option value="cliente"<?php echo $u["rol"] === "cliente" ? " selected" : ""; ?>>cliente</option>
                                <option value="admin"<?php echo $u["rol"] === "admin" ? " selected" : ""; ?>>admin</option>
                            </select>
                            <button class="btn-admin pequeno" name="accion" value="rol" type="submit">Cambiar rol</button>
                            <button class="btn-admin pequeno secundario" name="accion" value="alternar" type="submit">
                                <?php echo $u["activo"] ? "Desactivar" : "Activar"; ?></button>
                            <button class="btn-admin pequeno peligro" name="accion" value="eliminar" type="submit"
                                    onclick="return confirm('¿Eliminar este usuario?');">Eliminar</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_fin("Gestión de usuarios"); ?>
