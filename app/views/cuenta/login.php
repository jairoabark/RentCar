<section class="card card-body tarjeta-cuenta">
    <h1 class="h3">Iniciar sesión</h1>
    <form class="formulario-validar" method="post" action="<?= e(url("cuenta", "entrar")) ?>" novalidate>
        <?= campoCsrf() ?>
        <div class="mb-3">
            <label class="form-label" for="correo">Correo electrónico</label>
            <input class="form-control" type="email" id="correo" name="correo" autocomplete="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="contrasena">Contraseña</label>
            <input class="form-control" type="password" id="contrasena" name="contrasena" autocomplete="current-password" required>
        </div>
        <button class="btn btn-primary w-100">Ingresar</button>
    </form>
    <p class="text-center mt-3 mb-1"><a href="<?= e(url("cuenta", "recuperar")) ?>">¿Olvidó su contraseña?</a></p>
    <p class="text-center mb-0">¿No tiene cuenta? <a href="<?= e(url("cuenta", "registro")) ?>">Regístrese aquí</a></p>
</section>
