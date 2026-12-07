<?php
$enlaces = [
    "panel" => "Panel principal",
    "adminReserva" => "Reservas",
    "adminPago" => "Pagos",
];
if ($_SESSION["rol"] === "admin") {
    $enlaces["adminVehiculo"] = "Vehículos";
    $enlaces["adminUsuario"] = "Usuarios";
}
require __DIR__ . "/cabecera.php";
?>
<body>
<div class="d-lg-flex min-vh-100">
    <nav class="navbar-dark menu-lateral navbar-expand-lg p-3" aria-label="Menú del panel">
        <div class="d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="<?= e(url("panel")) ?>">Ruta Tica <span>Rent a Car</span></a>
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#menuAdmin" aria-controls="menuAdmin" aria-expanded="false" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
        <div class="collapse d-lg-block mt-3" id="menuAdmin">
            <ul class="nav flex-column gap-1">
                <?php foreach ($enlaces as $clave => $texto): ?>
                    <li><a class="nav-link <?= $menu === $clave ? "active" : "" ?>" href="<?= e(url($clave)) ?>"><?= $texto ?></a></li>
                <?php endforeach; ?>
                <li class="border-top border-secondary mt-2 pt-2"><a class="nav-link" href="<?= e(url("catalogo")) ?>">Ver catálogo</a></li>
                <li><a class="nav-link" href="<?= e(url("cuenta")) ?>">Mi cuenta</a></li>
            </ul>
            <form method="post" action="<?= e(url("cuenta", "salir")) ?>" class="mt-3">
                <?= campoCsrf() ?>
                <button class="btn btn-warning w-100">Cerrar sesión</button>
            </form>
        </div>
    </nav>
    <main class="contenido-admin p-3 p-lg-4">
        <p class="text-secondary mb-3"><?= e($_SESSION["nombre"]) ?> · <?= Usuario::ROLES[$_SESSION["rol"]] ?></p>
        <?php require __DIR__ . "/mensaje.php"; ?>
