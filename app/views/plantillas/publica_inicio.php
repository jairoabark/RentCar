<?php
$rol = $_SESSION["rol"] ?? "";
$enlaces = ["inicio" => ["Inicio", url("inicio")], "catalogo" => ["Catálogo", url("catalogo")], "contacto" => ["Contacto", url("contacto")]];
if ($rol === "cliente") {
    $enlaces["nueva"] = ["Reservar", url("reserva", "nueva")];
    $enlaces["reservas"] = ["Mis reservas", url("reserva")];
} elseif ($rol !== "") {
    $enlaces["panel"] = ["Panel", url("panel")];
}
require __DIR__ . "/cabecera.php";
?>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark barra">
    <div class="container">
        <a class="navbar-brand" href="index.php">Ruta Tica <span>Rent a Car</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <?php foreach ($enlaces as $clave => [$texto, $direccion]): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $menu === $clave ? "active" : "" ?>" href="<?= e($direccion) ?>"><?= $texto ?></a>
                    </li>
                <?php endforeach; ?>
                <?php if ($rol === ""): ?>
                    <li class="nav-item"><a class="btn btn-warning" href="<?= e(url("cuenta", "login")) ?>">Iniciar sesión</a></li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $menu === "cuenta" ? "active" : "" ?>" href="<?= e(url("cuenta")) ?>">Mi cuenta (<?= e($_SESSION["nombre"]) ?>)</a>
                    </li>
                    <li class="nav-item">
                        <form method="post" action="<?= e(url("cuenta", "salir")) ?>">
                            <?= campoCsrf() ?>
                            <button class="btn btn-warning">Cerrar sesión</button>
                        </form>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container flex-grow-1 py-4">
    <?php require __DIR__ . "/mensaje.php"; ?>
