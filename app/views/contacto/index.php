<h1>Servicio al cliente</h1>
<div class="row g-4">
    <div class="col-lg-7">
        <section class="card card-body">
            <h2 class="h5">Escríbanos</h2>
            <form class="formulario-validar" method="post" action="<?= e(url("contacto", "enviar")) ?>" novalidate>
                <?= campoCsrf() ?>
                <div class="mb-3">
                    <label class="form-label" for="nombre">Nombre</label>
                    <input class="form-control" type="text" id="nombre" name="nombre" maxlength="100" value="<?= e($datos["nombre"] ?? "") ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="correo">Correo electrónico</label>
                    <input class="form-control" type="email" id="correo" name="correo" maxlength="150" value="<?= e($datos["correo"] ?? "") ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="consulta">Consulta</label>
                    <textarea class="form-control" id="consulta" name="consulta" rows="5" maxlength="1000" required><?= e($datos["consulta"] ?? "") ?></textarea>
                </div>
                <button class="btn btn-primary">Enviar consulta</button>
            </form>
        </section>
    </div>
    <div class="col-lg-5">
        <section class="card card-body">
            <h2 class="h5">Información de contacto</h2>
            <p>Correo: contacto@rutatica.com<br>Horario: todos los días, de 7:00 a. m. a 7:00 p. m.</p>
            <h3 class="h5">Sedes</h3>
            <ul class="mb-0">
                <?php foreach ($sedes as $sede): ?>
                    <li><?= e($sede["nombre"]) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>
</div>
