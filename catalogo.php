<?php
// Catálogo dinámico: lee los vehículos activos desde MySQL y aplica los filtros en el servidor.
require_once __DIR__ . "/admin/conexion.php";

$categorias = ["Economico" => "Económico", "Sedan" => "Sedán", "SUV" => "SUV", "Pickup" => "Pick-up", "Microbus" => "Microbús"];
$transmisiones = ["Manual" => "Manual", "Automatica" => "Automática"];
$combustibles = ["Gasolina" => "Gasolina", "Diesel" => "Diésel", "Hibrido" => "Híbrido", "Electrico" => "Eléctrico"];

function h($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, "UTF-8"); }

$f_cat = $_GET["categoria"] ?? "";
$f_trans = $_GET["transmision"] ?? "";
$f_min = ($_GET["precioMin"] ?? "") !== "" ? (float) $_GET["precioMin"] : null;
$f_max = ($_GET["precioMax"] ?? "") !== "" ? (float) $_GET["precioMax"] : null;

$error_rango = ($f_min !== null && $f_min < 0) || ($f_max !== null && $f_max < 0)
    || ($f_min !== null && $f_max !== null && $f_min > $f_max);

$where = ["activo = 1"];
$tipos = "";
$params = [];
if (isset($categorias[$f_cat])) { $where[] = "categoria = ?"; $tipos .= "s"; $params[] = $f_cat; }
if (isset($transmisiones[$f_trans])) { $where[] = "transmision = ?"; $tipos .= "s"; $params[] = $f_trans; }
if ($f_min !== null && !$error_rango) { $where[] = "precio_dia >= ?"; $tipos .= "d"; $params[] = $f_min; }
if ($f_max !== null && !$error_rango) { $where[] = "precio_dia <= ?"; $tipos .= "d"; $params[] = $f_max; }

$vehiculos = [];
if (!$error_rango) {
    $stmt = $conexion->prepare("SELECT * FROM vehiculos WHERE " . implode(" AND ", $where) . " ORDER BY precio_dia ASC");
    if ($params) { $stmt->bind_param($tipos, ...$params); }
    $stmt->execute();
    $vehiculos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
$total = count($vehiculos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruta Tica Rent a Car</title>
    <link rel="stylesheet" href="public/css/diseno.css">
</head>
<body>
<div class="container">
    <header class="site-header">
        <div class="container-inner header-inner">
            <h1 class="logo">Ruta Tica Rent a Car</h1>
            <nav class="main-nav">
                <ul>
                    <li><a href="inicio.html">Inicio</a></li>
                    <li><a href="catalogo.php" class="active">Catálogo de Vehículos</a></li>
                    <li><a href="reservacion.php">Reservación</a></li>
                    <li><a href="app/views/login.html" class="btn btn-sesion">Iniciar Sesión</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="presentacion">
            <h1>Encuentra tu vehículo ideal</h1>
            <p>Descubre Costa Rica con Ruta Tica Rent a Car.</p>
        </section>

        <section class="filtros-container">
            <h2>Encuentra tu vehículo</h2>
            <p>Utiliza nuestros filtros para encontrar el vehículo que necesitas.</p>

            <form method="get" action="catalogo.php" class="filtros">
                <div class="filtro">
                    <label for="categoria">Categoría</label>
                    <select id="categoria" name="categoria">
                        <option value="">Todas las categorías</option>
                        <?php foreach ($categorias as $k => $t): ?>
                            <option value="<?php echo h($k); ?>"<?php echo $f_cat === $k ? " selected" : ""; ?>><?php echo h($t); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filtro">
                    <label for="precioMin">Precio mínimo por día</label>
                    <input type="number" id="precioMin" name="precioMin" min="0" placeholder="Precio mínimo" value="<?php echo $f_min !== null ? h($f_min) : ""; ?>">
                </div>
                <div class="filtro">
                    <label for="precioMax">Precio máximo por día</label>
                    <input type="number" id="precioMax" name="precioMax" min="0" placeholder="Precio máximo" value="<?php echo $f_max !== null ? h($f_max) : ""; ?>">
                </div>
                <div class="filtro">
                    <label for="transmision">Transmisión</label>
                    <select id="transmision" name="transmision">
                        <option value="">Todas</option>
                        <?php foreach ($transmisiones as $k => $t): ?>
                            <option value="<?php echo h($k); ?>"<?php echo $f_trans === $k ? " selected" : ""; ?>><?php echo h($t); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit">Filtrar</button>
                <a href="catalogo.php" class="btn btn-secundario">Limpiar filtros</a>
            </form>

            <p id="resultadoFiltros" aria-live="polite">
                <?php
                if ($error_rango) {
                    echo "El rango de precios no es válido.";
                } else {
                    echo $total . ($total === 1 ? " vehículo encontrado" : " vehículos encontrados");
                }
                ?>
            </p>
        </section>

        <section class="catalogo" id="catalogo">
            <h2>Nuestros vehículos</h2>
            <p>Encuentra el vehículo perfecto para tu viaje.</p>

            <div class="vehiculos">
                <?php foreach ($vehiculos as $v):
                    $nombre = $v["marca"] . " " . $v["modelo"];
                    $cat = $categorias[$v["categoria"]] ?? $v["categoria"];
                    $trans = $transmisiones[$v["transmision"]] ?? $v["transmision"];
                    $comb = $combustibles[$v["combustible"]] ?? $v["combustible"];
                    ?>
                    <div class="tarjeta">
                        <?php if (!empty($v["imagen_url"])): ?>
                            <img src="<?php echo h($v["imagen_url"]); ?>" alt="<?php echo h($nombre . " " . $v["anio"]); ?>">
                        <?php endif; ?>
                        <div class="informacion">
                            <h3><?php echo h($nombre); ?></h3>
                            <p>Año: <?php echo h($v["anio"]); ?></p>
                            <p>Categoría: <?php echo h($cat); ?></p>
                            <p>Transmisión: <?php echo h($trans); ?></p>
                            <p class="precio">₡<?php echo number_format((float) $v["precio_dia"], 0, ",", "."); ?> / día</p>
                            <p><a class="btn btn-principal" href="reservacion.php?vehiculo=<?php echo (int) $v["id_vehiculo"]; ?>">Reservar este vehículo</a></p>
                            <details>
                                <summary>Ver detalles</summary>
                                <div class="detalles">
                                    <p><strong>Marca:</strong> <?php echo h($v["marca"]); ?></p>
                                    <p><strong>Modelo:</strong> <?php echo h($v["modelo"]); ?></p>
                                    <p><strong>Año:</strong> <?php echo h($v["anio"]); ?></p>
                                    <p><strong>Categoría:</strong> <?php echo h($cat); ?></p>
                                    <p><strong>Transmisión:</strong> <?php echo h($trans); ?></p>
                                    <p><strong>Capacidad:</strong> <?php echo h($v["capacidad"]); ?> pasajeros</p>
                                    <p><strong>Combustible:</strong> <?php echo h($comb); ?></p>
                                </div>
                            </details>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (!$error_rango && $total === 0): ?>
                <p>No hay vehículos disponibles con esos filtros.</p>
            <?php endif; ?>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container-inner"><p>© 2026 Ruta Tica</p></div>
    </footer>
</div>
</body>
</html>
