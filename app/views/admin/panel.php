<h1>Panel principal</h1>
<div class="row g-3 mb-4">
    <?php
    $tarjetas = [
        "Reservas pendientes" => $resumen["pendientes"],
        "Reservas en total" => $resumen["reservas"],
        "Vehículos activos" => $resumen["vehiculos"],
        "Usuarios activos" => $resumen["usuarios"],
        "Ingresos pagados" => dinero($resumen["ingresos"]),
    ];
    foreach ($tarjetas as $texto => $valor): ?>
        <div class="col-6 col-xl">
            <div class="card card-body h-100">
                <span class="text-secondary"><?= $texto ?></span>
                <strong class="fs-3"><?= $valor ?></strong>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <section class="col-xl-8">
        <h2 class="h5">Últimas reservas</h2>
        <div class="card table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Código</th><th>Cliente</th><th>Vehículo</th><th>Retiro</th><th>Estado</th></tr></thead>
                <tbody>
                <?php foreach ($recientes as $r): ?>
                    <tr>
                        <td>RT-<?= $r["id_reserva"] ?></td>
                        <td><?= e($r["nombre"] . " " . $r["apellidos"]) ?></td>
                        <td><?= e($r["vehiculo"]) ?></td>
                        <td><?= fecha($r["fecha_inicio"]) ?></td>
                        <td><span class="badge <?= colorEstado($r["estado"]) ?>"><?= ucfirst($r["estado"]) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$recientes): ?><tr><td colspan="5">Todavía no hay reservas.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
    <section class="col-xl-4">
        <h2 class="h5">Vehículos más alquilados</h2>
        <ol class="list-group list-group-numbered">
            <?php foreach ($masAlquilados as $v): ?>
                <li class="list-group-item d-flex"><span class="ms-2 me-auto"><?= e($v["vehiculo"]) ?></span><strong><?= $v["total"] ?></strong></li>
            <?php endforeach; ?>
        </ol>
        <?php if (!$masAlquilados): ?><p class="card card-body">Todavía no hay datos.</p><?php endif; ?>
    </section>
</div>
