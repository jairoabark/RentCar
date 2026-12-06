<?php
require_once __DIR__ . "/reservas_common.php";
reserva_cliente();

$stmt = $conexion->prepare(
    "SELECT id_reserva, vehiculo, fecha_inicio, fecha_fin, precio_total, estado
     FROM reservas WHERE id_usuario = ? ORDER BY fecha_reserva DESC"
);
$stmt->bind_param("i", $_SESSION["id_usuario"]);
$stmt->execute();
$reservas = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis reservas - Ruta Tica Rent a Car</title>
    <link rel="stylesheet" href="public/css/diseno.css">
    <link rel="stylesheet" href="public/css/reservacion.css">
</head>
<body>
<div class="container">
    <header class="site-header"><div class="container-inner header-inner">
        <h1 class="logo">Ruta Tica Rent a Car</h1>
        <nav class="main-nav"><ul>
            <li><a href="inicio.html">Inicio</a></li>
            <li><a href="catalogo.php">Catálogo de vehículos</a></li>
            <li><a href="reservacion.php">Reservación</a></li>
            <li><a href="app/views/cliente.php">Mi cuenta</a></li>
            <li><a href="app/views/cerrar_sesion.php" class="btn btn-sesion">Cerrar sesión</a></li>
        </ul></nav>
    </div></header>

    <main class="contenido">
        <div class="submenu-reservas">
            <a href="reservacion.php">Nueva reservación</a>
            <a href="mis-reservas.php" class="activo">Mis reservas</a>
        </div>
        <h2 class="titulo-seccion">Mis reservas</h2>
        <p class="texto-seccion">Aquí puede consultar, modificar o cancelar sus reservaciones.</p>
        <?php reserva_mostrar_flash(); ?>

        <div class="tarjeta tabla-contenedor">
            <table class="tabla-reservas">
                <thead><tr>
                    <th>Código</th><th>Vehículo</th><th>Retiro</th><th>Devolución</th>
                    <th>Total</th><th>Estado</th><th>Acciones</th>
                </tr></thead>
                <tbody>
                <?php if ($reservas->num_rows === 0): ?>
                    <tr><td colspan="7">Todavía no tiene reservaciones registradas.</td></tr>
                <?php endif; ?>
                <?php while ($r = $reservas->fetch_assoc()):
                    $estadoClase = $r["estado"] === "cancelada" ? "estado-cancelada" :
                        ($r["estado"] === "finalizada" ? "estado-finalizada" : "estado-activa"); ?>
                    <tr>
                        <td>RT-<?php echo (int) $r["id_reserva"]; ?></td>
                        <td><?php echo reserva_e($r["vehiculo"]); ?></td>
                        <td><?php echo date("d/m/Y", strtotime($r["fecha_inicio"])); ?></td>
                        <td><?php echo date("d/m/Y", strtotime($r["fecha_fin"])); ?></td>
                        <td>₡<?php echo number_format((float) $r["precio_total"], 0, ",", "."); ?></td>
                        <td><span class="estado <?php echo $estadoClase; ?>"><?php echo reserva_e(ucfirst($r["estado"])); ?></span></td>
                        <td>
                            <?php if (in_array($r["estado"], ["pendiente", "confirmada"], true)): ?>
                                <div class="acciones">
                                    <a class="btn btn-secundario btn-pequeno" href="modificar-reserva.php?id=<?php echo (int) $r["id_reserva"]; ?>">Modificar</a>
                                    <a class="btn btn-peligro btn-pequeno" href="cancelar-reserva.php?id=<?php echo (int) $r["id_reserva"]; ?>">Cancelar</a>
                                </div>
                            <?php else: ?>-<?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
    <footer class="site-footer"><div class="container-inner"><p>© 2026 Ruta Tica</p></div></footer>
</div>
</body>
</html>
