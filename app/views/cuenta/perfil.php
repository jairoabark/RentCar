<h1>Mi cuenta</h1>
<div class="row g-4">
    <div class="col-lg-7">
        <section class="card card-body">
            <h2 class="h5">Datos personales</h2>
            <form class="formulario-validar" method="post" action="<?= e(url("cuenta", "guardar")) ?>" novalidate>
                <?= campoCsrf() ?>
                <?php $datos = $usuario; $bloquearCorreo = true; require __DIR__ . "/campos.php"; ?>
                <button class="btn btn-primary">Guardar datos</button>
            </form>
        </section>
    </div>
    <div class="col-lg-5">
        <section class="card card-body">
            <h2 class="h5">Cambiar contraseña</h2>
            <form class="formulario-validar" method="post" action="<?= e(url("cuenta", "cambiarContrasena")) ?>" novalidate>
                <?= campoCsrf() ?>
                <div class="mb-3">
                    <label class="form-label" for="actual">Contraseña actual</label>
                    <input class="form-control" type="password" id="actual" name="actual" autocomplete="current-password" required>
                </div>
                <?php $etiqueta = "Contraseña nueva"; require __DIR__ . "/campos_contrasena.php"; ?>
                <button class="btn btn-primary">Cambiar contraseña</button>
            </form>
        </section>
    </div>
</div>
