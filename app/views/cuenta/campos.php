<?php // Campos personales compartidos por el registro, el perfil y el panel. Usa $datos y $bloquearCorreo ?>
<div class="row g-3 mb-3">
    <div class="col-sm-6">
        <label class="form-label" for="nombre">Nombre</label>
        <input class="form-control" type="text" id="nombre" name="nombre" maxlength="100" value="<?= e($datos["nombre"] ?? "") ?>" required>
    </div>
    <div class="col-sm-6">
        <label class="form-label" for="apellidos">Apellidos</label>
        <input class="form-control" type="text" id="apellidos" name="apellidos" maxlength="100" value="<?= e($datos["apellidos"] ?? "") ?>" required>
    </div>
    <div class="col-sm-6">
        <label class="form-label" for="correo">Correo electrónico</label>
        <input class="form-control" type="email" id="correo" name="correo" maxlength="150" value="<?= e($datos["correo"] ?? "") ?>" required <?= !empty($bloquearCorreo) ? "readonly" : "" ?>>
    </div>
    <div class="col-sm-6">
        <label class="form-label" for="telefono">Teléfono (opcional)</label>
        <input class="form-control campo-telefono" type="tel" id="telefono" name="telefono" maxlength="9" placeholder="8888-8888" value="<?= e($datos["telefono"] ?? "") ?>">
    </div>
</div>
