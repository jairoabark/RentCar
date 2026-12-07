<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="mb-0">Reservas</h1>
    <a class="btn btn-warning" href="<?= e(url("adminReserva", "formulario")) ?>">Registrar reserva</a>
</div>

<form class="row g-2 mb-3" method="get" action="index.php">
    <input type="hidden" name="c" value="adminReserva">
    <div class="col-sm"><input class="form-control" type="search" name="buscar" placeholder="Cliente, correo o vehículo" aria-label="Buscar" value="<?= e($buscar) ?>"></div>
    <div class="col-sm">
        <select class="form-select" name="estado" aria-label="Estado">
            <option value="">Todos los estados</option>
            <?php foreach (Reserva::ESTADOS as $opcion): ?>
                <option value="<?= $opcion ?>" <?= elegido($estado, $opcion) ?>><?= ucfirst($opcion) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-primary">Filtrar</button></div>
</form>

<div class="card table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Código</th><th>Cliente</th><th>Vehículo</th><th>Fechas</th><th>Total</th><th>Estado</th><th>Pago</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($reservas as $r): ?>
            <tr>
                <td class="text-nowrap">RT-<?= $r["id_reserva"] ?></td>
                <td><?= e($r["nombre"] . " " . $r["apellidos"]) ?><br><small class="text-secondary"><?= e($r["correo"]) ?></small></td>
                <td><?= e($r["vehiculo"]) ?><br><small class="text-secondary"><?= e($r["sede_retiro"]) ?></small></td>
                <td class="text-nowrap"><?= fecha($r["fecha_inicio"]) ?><br><?= fecha($r["fecha_fin"]) ?></td>
                <td class="text-nowrap"><?= dinero($r["precio_total"]) ?></td>
                <td>
                    <span class="badge <?= colorEstado($r["estado"]) ?>"><?= ucfirst($r["estado"]) ?></span>
                    <?php if ($r["motivo_cancelacion"]): ?><br><small class="text-secondary"><?= e($r["motivo_cancelacion"]) ?></small><?php endif; ?>
                </td>
                <td><span class="badge <?= colorEstado($r["estado_pago"]) ?>"><?= ucfirst($r["estado_pago"]) ?></span></td>
                <td>
                    <div class="d-flex flex-column gap-1">
                        <?php
                        $cambios = Reserva::CAMBIOS[$r["estado"]];
                        $idFila = $r["id_reserva"];
                        $controlador = "adminReserva";
                        require __DIR__ . "/cambio_estado.php";
                        ?>
                        <div class="d-flex gap-1">
                        <?php if (Reserva::sePuedePagar($r)): ?>
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url("adminReserva", "formulario", ["id" => $r["id_reserva"]])) ?>">Editar</a>
                        <?php endif; ?>
                        <?php if ($_SESSION["rol"] === "admin"): ?>
                            <form method="post" action="<?= e(url("adminReserva", "eliminar")) ?>" data-confirmar="¿Eliminar la reserva RT-<?= $r["id_reserva"] ?>?">
                                <?= campoCsrf() ?>
                                <input type="hidden" name="id" value="<?= $r["id_reserva"] ?>">
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        <?php endif; ?>
                        </div>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$reservas): ?><tr><td colspan="8">No hay reservas con esos filtros.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
