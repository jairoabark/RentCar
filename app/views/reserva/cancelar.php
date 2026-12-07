<h1>Cancelar reserva</h1>
<div class="row g-4">
    <div class="col-lg-8">
        <form class="card card-body formulario-validar" method="post" action="<?= e(url("reserva", "confirmarCancelacion")) ?>" data-confirmar="¿Cancelar la reserva RT-<?= $reserva["id_reserva"] ?>? Las fechas quedarán libres para otros clientes." novalidate>
            <?= campoCsrf() ?>
            <input type="hidden" name="id" value="<?= $reserva["id_reserva"] ?>">
            <div class="mb-3">
                <label class="form-label" for="motivo">Motivo</label>
                <select class="form-select" id="motivo" name="motivo" required>
                    <option value="">Seleccione un motivo</option>
                    <?php foreach (Reserva::MOTIVOS as $motivo): ?>
                        <option><?= e($motivo) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="comentario">Comentario (opcional)</label>
                <textarea class="form-control" id="comentario" name="comentario" rows="4" maxlength="500"></textarea>
            </div>
            <div class="d-flex gap-2 justify-content-end">
                <a class="btn btn-outline-secondary" href="<?= e(url("reserva")) ?>">Volver</a>
                <button class="btn btn-danger">Cancelar reserva</button>
            </div>
        </form>
    </div>
    <div class="col-lg-4"><?php require __DIR__ . "/detalle.php"; ?></div>
</div>
