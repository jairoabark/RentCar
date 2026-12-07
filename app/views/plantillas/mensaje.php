<?php if ($mensaje): ?>
    <div class="alert alert-<?= e($mensaje["tipo"]) ?> alert-dismissible" role="alert">
        <?= e($mensaje["texto"]) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>
