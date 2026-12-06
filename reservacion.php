<?php
require_once __DIR__ . "/reservas_common.php";
reserva_cliente();

$vehiculos = [];
$resultado = $conexion->query(
    "SELECT id_vehiculo, marca, modelo, anio, precio_dia
     FROM vehiculos WHERE activo = 1 ORDER BY marca, modelo"
);
while ($fila = $resultado->fetch_assoc()) {
    $vehiculos[] = $fila;
}
$vehiculoSeleccionado = (int) ($_GET["vehiculo"] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva reservación - Ruta Tica Rent a Car</title>
    <link rel="stylesheet" href="public/css/diseno.css">
    <link rel="stylesheet" href="public/css/reservacion.css">
</head>
<body>
<div class="container">
    <header class="site-header">
        <div class="container-inner header-inner">
            <h1 class="logo">Ruta Tica Rent a Car</h1>
            <nav class="main-nav"><ul>
                <li><a href="inicio.html">Inicio</a></li>
                <li><a href="catalogo.php">Catálogo de vehículos</a></li>
                <li><a href="reservacion.php" class="active">Reservación</a></li>
                <li><a href="app/views/cliente.php">Mi cuenta</a></li>
                <li><a href="app/views/cerrar_sesion.php" class="btn btn-sesion">Cerrar sesión</a></li>
            </ul></nav>
        </div>
    </header>

    <main class="contenido">
        <div class="submenu-reservas">
            <a href="reservacion.php" class="activo">Nueva reservación</a>
            <a href="mis-reservas.php">Mis reservas</a>
        </div>
        <h2 class="titulo-seccion">Reservar un vehículo</h2>
        <p class="texto-seccion">Seleccione el vehículo, las fechas y el seguro para consultar el costo del alquiler.</p>
        <?php reserva_mostrar_flash(); ?>

        <div class="reserva-grid">
            <form id="form-reserva" class="tarjeta" method="post" action="guardar_reserva.php">
                <?php echo reserva_csrf_campo(); ?>
                <h3>Datos de la reservación</h3>

                <div class="campo">
                    <label for="vehiculo">Vehículo</label>
                    <select id="vehiculo" name="id_vehiculo" required>
                        <option value="">Seleccione un vehículo</option>
                        <?php foreach ($vehiculos as $v):
                            $nombre = $v["marca"] . " " . $v["modelo"] . " " . $v["anio"]; ?>
                            <option value="<?php echo (int) $v["id_vehiculo"]; ?>"
                                data-nombre="<?php echo reserva_e($nombre); ?>"
                                data-precio="<?php echo reserva_e($v["precio_dia"]); ?>"
                                <?php echo $vehiculoSeleccionado === (int) $v["id_vehiculo"] ? "selected" : ""; ?>>
                                <?php echo reserva_e($nombre); ?> - ₡<?php echo number_format((float) $v["precio_dia"], 0, ",", "."); ?>/día
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="fila-campos">
                    <div class="campo">
                        <label for="fecha-inicio">Fecha de retiro</label>
                        <input type="date" id="fecha-inicio" name="fecha_inicio" required>
                    </div>
                    <div class="campo">
                        <label for="fecha-fin">Fecha de devolución</label>
                        <input type="date" id="fecha-fin" name="fecha_fin" required>
                    </div>
                </div>

                <div class="fila-campos">
                    <div class="campo">
                        <label for="sede-retiro">Lugar de retiro</label>
                        <select id="sede-retiro" name="lugar_entrega" required>
                            <option value="Aeropuerto Juan Santamaría">Aeropuerto Juan Santamaría</option>
                            <option value="San José Centro">San José Centro</option>
                            <option value="Aeropuerto de Liberia">Aeropuerto de Liberia</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="hora-retiro">Hora de retiro</label>
                        <input type="time" id="hora-retiro" name="hora_retiro" value="09:00" required>
                    </div>
                </div>

                <div class="campo">
                    <label for="sede-devolucion">Lugar de devolución</label>
                    <select id="sede-devolucion" name="lugar_devolucion" required>
                        <option value="Aeropuerto Juan Santamaría">Aeropuerto Juan Santamaría</option>
                        <option value="San José Centro">San José Centro</option>
                        <option value="Aeropuerto de Liberia">Aeropuerto de Liberia</option>
                    </select>
                </div>

                <fieldset class="seguros">
                    <legend>Seguro</legend>
                    <label class="opcion-seguro">
                        <input type="radio" name="seguro" value="basico" data-precio="6000" checked>
                        <span><strong>Básico - ₡6 000/día</strong><small>Cubre daños a terceros.</small></span>
                    </label>
                    <label class="opcion-seguro">
                        <input type="radio" name="seguro" value="completo" data-precio="12000">
                        <span><strong>Completo - ₡12 000/día</strong><small>Cubre daños a terceros, al vehículo y robo.</small></span>
                    </label>
                </fieldset>

                <div id="mensaje" class="mensaje" aria-live="polite"></div>
                <div class="botones">
                    <button type="button" id="btn-disponibilidad" class="btn btn-secundario">Consultar disponibilidad</button>
                    <button type="submit" class="btn btn-principal">Confirmar reservación</button>
                </div>
            </form>

            <aside class="tarjeta resumen">
                <h3>Resumen de la reservación</h3>
                <ul class="lista-resumen">
                    <li><span>Vehículo</span><span id="res-vehiculo">-</span></li>
                    <li><span>Retiro</span><span id="res-inicio">-</span></li>
                    <li><span>Devolución</span><span id="res-fin">-</span></li>
                    <li><span>Días</span><span id="res-dias">0</span></li>
                </ul>
                <ul class="lista-resumen">
                    <li><span>Alquiler</span><span id="res-alquiler">₡0</span></li>
                    <li><span>Seguro</span><span id="res-seguro">₡0</span></li>
                    <li><span>Subtotal</span><span id="res-subtotal">₡0</span></li>
                    <li><span>IVA (13%)</span><span id="res-iva">₡0</span></li>
                </ul>
                <div class="total"><span>Total</span><span id="res-total">₡0</span></div>
            </aside>
        </div>
    </main>
    <footer class="site-footer"><div class="container-inner"><p>© 2026 Ruta Tica</p></div></footer>
</div>
<script src="public/js/reservacion.js"></script>
</body>
</html>
