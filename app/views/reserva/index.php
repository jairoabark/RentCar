<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="mb-0">Mis reservas</h1>
    <a class="btn btn-warning" href="<?= e(url("reserva", "nueva")) ?>">Nueva reserva</a>
</div>

<?php if (!$reservas): ?>
    <div class="card card-body text-center py-5">
        <p>Todavía no tiene reservas.</p>
        <p class="mb-0"><a class="btn btn-primary" href="<?= e(url("catalogo")) ?>">Ver vehículos</a></p>
    </div>
<?php else: ?>
    <div class="card table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Código</th><th>Vehículo</th><th>Retiro</th><th>Devolución</th><th>Total</th><th>Estado</th><th>Pago</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($reservas as $r): ?>
                <tr>
                    <td>RT-<?= $r["id_reserva"] ?></td>
                    <td><?= e($r["vehiculo"]) ?></td>
                    <td><?= fecha($r["fecha_inicio"]) ?><br><small class="text-secondary"><?= e($r["sede_retiro"]) ?></small></td>
                    <td><?= fecha($r["fecha_fin"]) ?><br><small class="text-secondary"><?= e($r["sede_devolucion"]) ?></small></td>
                    <td class="text-nowrap"><?= dinero($r["precio_total"]) ?></td>
                    <td><span class="badge <?= colorEstado($r["estado"]) ?>"><?= ucfirst($r["estado"]) ?></span></td>
                    <td><span class="badge <?= colorEstado($r["estado_pago"]) ?>"><?= ucfirst($r["estado_pago"]) ?></span></td>
                    <td>
                        <div class="d-flex gap-1">
                            <?php if (Reserva::sePuedePagar($r)): ?>
                                <a class="btn btn-sm btn-primary" href="<?= e(url("pago", "index", ["id" => $r["id_reserva"]])) ?>">Pagar</a>
                            <?php endif; ?>
                            <?php if (Reserva::sePuedeModificar($r)): ?>
                                <a class="btn btn-sm btn-outline-primary" href="<?= e(url("reserva", "editar", ["id" => $r["id_reserva"]])) ?>">Modificar</a>
                            <?php endif; ?>
                            <?php if (Reserva::sePuedeCancelar($r)): ?>
                                <a class="btn btn-sm btn-outline-danger" href="<?= e(url("reserva", "cancelar", ["id" => $r["id_reserva"]])) ?>">Cancelar</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
