<?php
// Plantilla común del panel (menú lateral + encabezado + mensajes).
function admin_inicio(string $titulo, string $subtitulo, string $activo): void
{
    $menu = [
        "index"     => ["index.php", "Panel principal"],
        "vehiculos" => ["vehiculos.php", "Gestión de vehículos"],
        "usuarios"  => ["usuarios.php", "Gestión de usuarios"],
        "reservas"  => ["reservas.php", "Gestión de reservas"],
        "pagos"     => ["pagos.php", "Gestión de pagos"],
    ];
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($titulo); ?> | Ruta Tica Rent a Car</title>
    <link rel="stylesheet" href="../css/estilos-admin.css">
</head>
<body>
<div class="contenedor">
    <aside class="menu-lateral">
        <div class="logo">
            <h2>Ruta Tica</h2>
            <p>Rent a Car</p>
        </div>
        <nav>
            <ul>
                <?php foreach ($menu as $clave => [$url, $texto]): ?>
                    <li>
                        <a href="<?php echo $url; ?>"<?php echo $clave === $activo ? ' class="activo"' : ""; ?>>
                            <?php echo $texto; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
                <li><a href="../catalogo.php">Ver catálogo público</a></li>
            </ul>
        </nav>
    </aside>

    <main class="contenido">
        <header class="encabezado">
            <div>
                <h1><?php echo e($titulo); ?></h1>
                <p><?php echo e($subtitulo); ?></p>
            </div>
            <div class="administrador">
                <span><?php echo e($_SESSION["nombre"] ?? "Administrador"); ?></span>
                <a href="../app/views/cerrar_sesion.php">Cerrar sesión</a>
            </div>
        </header>

        <?php if (!empty($_SESSION["flash"])): ?>
            <div class="alerta alerta-<?php echo e($_SESSION["flash"]["tipo"]); ?>">
                <?php echo e($_SESSION["flash"]["texto"]); ?>
            </div>
            <?php unset($_SESSION["flash"]); ?>
        <?php endif; ?>
<?php
}

function admin_fin(string $pie): void
{
    ?>
        <footer class="pie-pagina">
            <p>Ruta Tica Rent a Car | <?php echo e($pie); ?></p>
        </footer>
    </main>
</div>
</body>
</html>
<?php
}
