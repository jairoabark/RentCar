<?php // Lista de estados posibles. Usa $cambios, $idFila y $controlador ?>
<?php if ($cambios): ?>
    <form class="d-flex gap-1" method="post" action="<?= e(url($controlador, "estado")) ?>">
        <?= campoCsrf() ?>
        <input type="hidden" name="id" value="<?= $idFila ?>">
        <select class="form-select form-select-sm selector-estado" name="estado" aria-label="Nuevo estado" required>
            <option value="">Cambiar a</option>
            <?php foreach ($cambios as $opcion): ?>
                <option value="<?= $opcion ?>"><?= ucfirst($opcion) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-sm btn-primary">Aplicar</button>
    </form>
<?php endif; ?>
