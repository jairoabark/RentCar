<section class="card card-body tarjeta-cuenta ancha">
    <h1 class="h3">Crear cuenta</h1>
    <form class="formulario-validar" method="post" action="<?= e(url("cuenta", "registrar")) ?>" novalidate>
        <?= campoCsrf() ?>
        <?php require __DIR__ . "/campos.php"; ?>
        <?php require __DIR__ . "/campos_contrasena.php"; ?>
        <button class="btn btn-primary w-100">Crear cuenta</button>
    </form>
    <p class="text-center mt-3 mb-0">¿Ya tiene cuenta? <a href="<?= e(url("cuenta", "login")) ?>">Inicie sesión</a></p>
</section>
