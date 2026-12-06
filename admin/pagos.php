<?php
require_once "auth.php";
require_once "layout.php";

$estados = ["pendiente", "pagado", "reembolsado"];
$metodos = ["efectivo", "tarjeta", "transferencia"];
$f_estado = $_GET["estado"] ?? "";

$sql = "SELECT p.id_pago, p.id_reserva, u.nombre, u.apellidos, p.monto, p.metodo_pago, p.estado, p.fecha_pago
        FROM pagos p
        INNER JOIN reservas r ON p.id_reserva = r.id_reserva
        INNER JOIN usuarios u ON r.id_usuario = u.id_usuario"
     . (in_array($f_estado, $estados, true) ? " WHERE p.estado = ?" : "") . " ORDER BY p.id_pago DESC";
$stmt = $conexion->prepare($sql);
if (in_array($f_estado, $estados, true)) { $stmt->bind_param("s", $f_estado); }
$stmt->execute();
$resultado = $stmt->get_result();

// Reservas disponibles para registrar un pago nuevo
$reservas = $conexion->query(
    "SELECT r.id_reserva, r.vehiculo, r.precio_total, u.nombre, u.apellidos
     FROM reservas r INNER JOIN usuarios u ON r.id_usuario = u.id_usuario
     WHERE r.estado <> 'cancelada' ORDER BY r.id_reserva DESC"
);

admin_inicio("Gestión de pagos", "Administración de los pagos asociados a las reservas.", "pagos");
?>
<section class="seccion-informacion">
    <h2>Registrar pago</h2>
    <form method="post" action="pago_accion.php" class="formulario">
        <?php echo csrf_campo(); ?>
        <input type="hidden" name="accion" value="crear">
        <div class="campo"><label>Reserva *</label>
            <select name="id_reserva" required>
                <option value="">Seleccione…</option>
                <?php while ($r = $reservas->fetch_assoc()): ?>
                    <option value="<?php echo (int) $r["id_reserva"]; ?>">
                        #<?php echo (int) $r["id_reserva"]; ?> – <?php echo e($r["nombre"] . " " . $r["apellidos"] . " – " . $r["vehiculo"] . " – " . dinero($r["precio_total"])); ?>
                    </option>
                <?php endwhile; ?></select></div>
        <div class="campo"><label>Monto (₡) *</label>
            <input type="number" name="monto" min="0.01" step="0.01" required></div>
        <div class="campo"><label>Método *</label>
            <select name="metodo_pago" required>
                <?php foreach ($metodos as $m): ?><option value="<?php echo $m; ?>"><?php echo ucfirst($m); ?></option><?php endforeach; ?></select></div>
        <div class="campo"><label>Estado *</label>
            <select name="estado" required>
                <?php foreach ($estados as $s): ?><option value="<?php echo $s; ?>"><?php echo ucfirst($s); ?></option><?php endforeach; ?></select></div>
        <div class="campo completo"><button class="btn-admin exito" type="submit">Registrar pago</button></div>
    </form>
</section>

<section class="seccion-informacion">
    <h2>Pagos del sistema</h2>
    <form method="get" class="barra-filtros">
        <div class="campo"><label>Estado</label>
            <select name="estado"><option value="">Todos</option>
                <?php foreach ($estados as $s): ?>
                    <option value="<?php echo $s; ?>"<?php echo $f_estado === $s ? " selected" : ""; ?>><?php echo ucfirst($s); ?></option>
                <?php endforeach; ?></select></div>
        <button class="btn-admin" type="submit">Filtrar</button>
        <a class="btn-admin secundario" href="pagos.php">Limpiar</a>
    </form>

    <p>Total de pagos: <strong><?php echo $resultado->num_rows; ?></strong></p>

    <div class="tabla-contenedor">
        <table>
            <thead><tr><th>ID Pago</th><th>Reserva</th><th>Cliente</th><th>Monto</th><th>Método</th><th>Estado</th><th>Fecha</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php if ($resultado->num_rows === 0): ?>
                <tr><td colspan="8">No hay pagos con esos criterios.</td></tr>
            <?php endif; ?>
            <?php while ($p = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo e($p["id_pago"]); ?></td>
                    <td>#<?php echo e($p["id_reserva"]); ?></td>
                    <td><?php echo e($p["nombre"] . " " . $p["apellidos"]); ?></td>
                    <td><?php echo dinero($p["monto"]); ?></td>
                    <td><?php echo e($p["metodo_pago"]); ?></td>
                    <td><span class="etiqueta <?php echo e($p["estado"]); ?>"><?php echo e($p["estado"]); ?></span></td>
                    <td><?php echo e($p["fecha_pago"]); ?></td>
                    <td class="acciones">
                        <form method="post" action="pago_accion.php">
                            <?php echo csrf_campo(); ?>
                            <input type="hidden" name="id" value="<?php echo (int) $p["id_pago"]; ?>">
                            <select name="estado">
                                <?php foreach ($estados as $s): ?>
                                    <option value="<?php echo $s; ?>"<?php echo $p["estado"] === $s ? " selected" : ""; ?>><?php echo $s; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn-admin pequeno" name="accion" value="estado" type="submit">Actualizar</button>
                            <button class="btn-admin pequeno peligro" name="accion" value="eliminar" type="submit"
                                    onclick="return confirm('¿Eliminar el pago?');">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_fin("Gestión de pagos"); ?>
