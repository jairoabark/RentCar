<section class="card card-body tarjeta-cuenta">
    <h1 class="h3">Recuperar contraseña</h1>
    <p>Escriba el correo de su cuenta y le enviaremos un enlace para crear una contraseña nueva.</p>
    <form class="formulario-validar" method="post" action="<?= e(url("cuenta", "enviarRecuperacion")) ?>" novalidate>
        <?= campoCsrf() ?>
        <div class="mb-3">
            <label class="form-label" for="correo">Correo electrónico</label>
            <input class="form-control" type="email" id="correo" name="correo" autocomplete="email" required>
        </div>
        <button class="btn btn-primary w-100">Enviar enlace</button>
    </form>
    <p class="text-center mt-3 mb-0"><a href="<?= e(url("cuenta", "login")) ?>">Volver a iniciar sesión</a></p>
</section>
