<section class="card card-body tarjeta-cuenta">
    <h1 class="h3">Nueva contraseña</h1>
    <form class="formulario-validar" method="post" action="<?= e(url("cuenta", "guardarContrasena")) ?>" novalidate>
        <?= campoCsrf() ?>
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <?php $etiqueta = "Contraseña nueva"; require __DIR__ . "/campos_contrasena.php"; ?>
        <button class="btn btn-primary w-100">Guardar contraseña</button>
    </form>
</section>
