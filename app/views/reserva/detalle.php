<?php // Tarjeta con los datos de $reserva ?>
<aside class="card card-body resumen">
    <h2 class="h5">Reserva RT-<?= $reserva["id_reserva"] ?></h2>
    <dl class="detalle">
        <dt>Vehículo</dt><dd><?= e($reserva["vehiculo"]) ?></dd>
        <dt>Retiro</dt><dd><?= fecha($reserva["fecha_inicio"]) ?>, <?= substr($reserva["hora_retiro"], 0, 5) ?></dd>
        <dt>Devolución</dt><dd><?= fecha($reserva["fecha_fin"]) ?></dd>
        <dt>Seguro</dt><dd><?= e($reserva["seguro"]) ?></dd>
        <dt>Subtotal</dt><dd><?= dinero($reserva["subtotal"]) ?></dd>
        <dt>IVA (13%)</dt><dd><?= dinero($reserva["impuesto"]) ?></dd>
        <dt class="fs-5">Total</dt><dd class="fs-5"><?= dinero($reserva["precio_total"]) ?></dd>
    </dl>
</aside>
