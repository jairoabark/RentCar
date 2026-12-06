<?php
require_once "auth.php";
require_once "layout.php";

function contar(mysqli $c, string $sql): int
{
    $r = $c->query($sql);
    return $r ? (int) $r->fetch_assoc()["total"] : 0;
}

$total_usuarios   = contar($conexion, "SELECT COUNT(*) AS total FROM usuarios");
$total_vehiculos  = contar($conexion, "SELECT COUNT(*) AS total FROM vehiculos WHERE activo = 1");
$total_reservas   = contar($conexion, "SELECT COUNT(*) AS total FROM reservas");
$total_pendientes = contar($conexion, "SELECT COUNT(*) AS total FROM reservas WHERE estado = 'pendiente'");
$total_pagos      = contar($conexion, "SELECT COUNT(*) AS total FROM pagos");

admin_inicio("Panel de Administración", "Bienvenido al sistema administrativo de Ruta Tica Rent a Car.", "index");
?>
<section class="resumen">
    <div class="tarjeta"><h3>Vehículos activos</h3><p class="numero"><?php echo $total_vehiculos; ?></p><span>En el catálogo</span></div>
    <div class="tarjeta"><h3>Usuarios registrados</h3><p class="numero"><?php echo $total_usuarios; ?></p><span>Clientes y administradores</span></div>
    <div class="tarjeta"><h3>Reservas realizadas</h3><p class="numero"><?php echo $total_reservas; ?></p><span>Total de reservaciones</span></div>
    <div class="tarjeta"><h3>Reservas pendientes</h3><p class="numero"><?php echo $total_pendientes; ?></p><span>Por gestionar</span></div>
    <div class="tarjeta"><h3>Pagos registrados</h3><p class="numero"><?php echo $total_pagos; ?></p><span>Transacciones del sistema</span></div>
</section>

<section class="accesos">
    <h2>Accesos rápidos</h2>
    <div class="accesos-contenedor">
        <a href="vehiculos.php" class="acceso"><h3>Vehículos</h3><p>Registrar, editar y desactivar la flota.</p></a>
        <a href="usuarios.php" class="acceso"><h3>Usuarios</h3><p>Administrar roles y cuentas.</p></a>
        <a href="reservas.php" class="acceso"><h3>Reservas</h3><p>Consultar y cambiar el estado de reservaciones.</p></a>
        <a href="pagos.php" class="acceso"><h3>Pagos</h3><p>Registrar y gestionar pagos.</p></a>
    </div>
</section>
<?php admin_fin("Panel administrativo"); ?>
