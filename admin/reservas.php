<?php
require_once "auth.php";
require_once "layout.php";

$estados = ["pendiente", "confirmada", "cancelada", "finalizada"];
$f_estado = $_GET["estado"] ?? "";
$f_q = trim($_GET["q"] ?? "");

$where = [];
$tipos = "";
$params = [];
if (in_array($f_estado, $estados, true)) { $where[] = "r.estado = ?"; $tipos .= "s"; $params[] = $f_estado; }
if ($f_q !== "") {
    $where[] = "(CONCAT(u.nombre, ' ', u.apellidos) LIKE ? OR u.correo LIKE ? OR r.vehiculo LIKE ?)";
    $tipos .= "sss";
    array_push($params, "%$f_q%", "%$f_q%", "%$f_q%");
}

$sql = "SELECT r.id_reserva, u.nombre, u.apellidos, u.correo, r.vehiculo, r.fecha_inicio, r.fecha_fin,
               r.lugar_entrega, r.lugar_devolucion, r.estado, r.precio_total
        FROM reservas r INNER JOIN usuarios u ON r.id_usuario = u.id_usuario"
     . ($where ? " WHERE " . implode(" AND ", $where) : "") . " ORDER BY r.id_reserva DESC";
$stmt = $conexion->prepare($sql);
if ($params) { $stmt->bind_param($tipos, ...$params); }
$stmt->execute();
$resultado = $stmt->get_result();

admin_inicio("Gestión de reservas", "Administración de las reservaciones de vehículos.", "reservas");
?>
<section class="seccion-informacion">
    <h2>Reservas del sistema</h2>

    <form method="get" class="barra-filtros">
        <div class="campo"><label>Buscar</label>
            <input type="text" name="q" value="<?php echo e($f_q); ?>" placeholder="Cliente, correo o vehículo"></div>
        <div class="campo"><label>Estado</label>
            <select name="estado"><option value="">Todos</option>
                <?php foreach ($estados as $s): ?>
                    <option value="<?php echo $s; ?>"<?php echo $f_estado === $s ? " selected" : ""; ?>><?php echo ucfirst($s); ?></option>
                <?php endforeach; ?></select></div>
        <button class="btn-admin" type="submit">Filtrar</button>
        <a class="btn-admin secundario" href="reservas.php">Limpiar</a>
    </form>

    <p>Total de reservas: <strong><?php echo $resultado->num_rows; ?></strong></p>

    <div class="tabla-contenedor">
        <table>
            <thead><tr><th>ID</th><th>Cliente</th><th>Vehículo</th><th>Inicio</th><th>Fin</th>
                <th>Entrega</th><th>Devolución</th><th>Estado</th><th>Total</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php if ($resultado->num_rows === 0): ?>
                <tr><td colspan="10">No hay reservas con esos criterios.</td></tr>
            <?php endif; ?>
            <?php while ($r = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo e($r["id_reserva"]); ?></td>
                    <td><?php echo e($r["nombre"] . " " . $r["apellidos"]); ?><br><small><?php echo e($r["correo"]); ?></small></td>
                    <td><?php echo e($r["vehiculo"]); ?></td>
                    <td><?php echo e($r["fecha_inicio"]); ?></td>
                    <td><?php echo e($r["fecha_fin"]); ?></td>
                    <td><?php echo e($r["lugar_entrega"]); ?></td>
                    <td><?php echo e($r["lugar_devolucion"]); ?></td>
                    <td><span class="etiqueta <?php echo e($r["estado"]); ?>"><?php echo e($r["estado"]); ?></span></td>
                    <td><?php echo dinero($r["precio_total"]); ?></td>
                    <td class="acciones">
                        <form method="post" action="reserva_accion.php">
                            <?php echo csrf_campo(); ?>
                            <input type="hidden" name="id" value="<?php echo (int) $r["id_reserva"]; ?>">
                            <select name="estado">
                                <?php foreach ($estados as $s): ?>
                                    <option value="<?php echo $s; ?>"<?php echo $r["estado"] === $s ? " selected" : ""; ?>><?php echo $s; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn-admin pequeno" name="accion" value="estado" type="submit">Actualizar</button>
                            <button class="btn-admin pequeno peligro" name="accion" value="eliminar" type="submit"
                                    onclick="return confirm('¿Eliminar la reserva?');">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_fin("Gestión de reservas"); ?>
