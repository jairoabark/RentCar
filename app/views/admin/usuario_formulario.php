<h1><?= e($titulo) ?></h1>
<form class="card card-body formulario-validar" method="post" action="<?= e(url("adminUsuario", "guardar")) ?>" novalidate>
    <?= campoCsrf() ?>
    <input type="hidden" name="id" value="<?= $id ?>">
    <?php $datos = $u; require __DIR__ . "/../cuenta/campos.php"; ?>
    <div class="mb-3">
        <label class="form-label" for="rol">Rol</label>
        <select class="form-select" id="rol" name="rol" required>
            <?php foreach (Usuario::ROLES as $valor => $texto): ?>
                <option value="<?= $valor ?>" <?= elegido($u["rol"], $valor) ?>><?= $texto ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php if ($id === 0) { require __DIR__ . "/../cuenta/campos_contrasena.php"; } ?>
    <div class="d-flex gap-2 justify-content-end">
        <a class="btn btn-outline-secondary" href="<?= e(url("adminUsuario")) ?>">Volver</a>
        <button class="btn btn-primary">Guardar usuario</button>
    </div>
</form>
