<div class="mb-3">
    <label class="form-label" for="nueva"><?= $etiqueta ?? "Contraseña" ?></label>
    <input class="form-control campo-contrasena" type="password" id="nueva" name="contrasena" maxlength="72" autocomplete="new-password" required>
    <div class="form-text">Mínimo 8 caracteres, con letras y números.</div>
</div>
<div class="mb-3">
    <label class="form-label" for="confirmar">Confirmar contraseña</label>
    <input class="form-control campo-confirmar" type="password" id="confirmar" name="confirmar" maxlength="72" autocomplete="new-password" required>
</div>
