<h1>Pagos</h1>

<section class="card card-body mb-4">
    <h2 class="h5">Registrar pago en sucursal</h2>
    <?php if (!$porCobrar): ?>
        <p class="mb-0">No hay reservas por cobrar.</p>
    <?php else: ?>
        <form class="row g-3 formulario-validar" method="post" action="<?= e(url("adminPago", "registrar")) ?>" novalidate>
            <?= campoCsrf() ?>
            <div class="col-lg-5">
                <label class="form-label" for="reserva">Reserva</label>
                <select class="form-select" id="reserva" name="id_reserva" required>
                    <option value="">Seleccione una reserva</option>
                    <?php foreach ($porCobrar as $r): ?>
                        <option value="<?= $r["id_reserva"] ?>">RT-<?= $r["id_reserva"] ?> - <?= e($r["nombre"] . " " . $r["apellidos"]) ?> - <?= dinero($r["precio_total"]) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label" for="metodo">Método</label>
                <select class="form-select" id="metodo" name="metodo" required>
                    <?php foreach (Pago::METODOS as $valor => $texto): ?>
                        <option value="<?= $valor ?>"><?= $texto ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="referencia">Comprobante (opcional)</label>
                <input class="form-control" type="text" id="referencia" name="referencia" maxlength="30">
            </div>
            <div class="col-lg-2 boton-alineado"><button class="btn btn-primary w-100">Registrar</button></div>
        </form>
    <?php endif; ?>
</section>

<form class="row g-2 mb-3" method="get" action="index.php">
    <input type="hidden" name="c" value="adminPago">
    <div class="col-sm-4">
        <select class="form-select" name="estado" aria-label="Estado">
            <option value="">Todos los estados</option>
            <?php foreach (Pago::ESTADOS as $opcion): ?>
                <option value="<?= $opcion ?>" <?= elegido($estado, $opcion) ?>><?= ucfirst($opcion) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-primary">Filtrar</button></div>
</form>

<div class="card table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Reserva</th><th>Cliente</th><th>Monto</th><th>Método</th><th>Fecha</th><th>Estado</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($pagos as $p): ?>
            <tr>
                <td>RT-<?= $p["id_reserva"] ?><br><small class="text-secondary"><?= e($p["vehiculo"]) ?></small></td>
                <td><?= e($p["nombre"] . " " . $p["apellidos"]) ?></td>
                <td class="text-nowrap"><?= dinero($p["monto"]) ?></td>
                <td><?= Pago::METODOS[$p["metodo_pago"]] ?> <?= $p["lugar"] === "linea" ? "en línea" : "en sucursal" ?><br><small class="text-secondary"><?= e($p["referencia"]) ?></small></td>
                <td><?= fecha($p["fecha_pago"]) ?></td>
                <td><span class="badge <?= colorEstado($p["estado"]) ?>"><?= ucfirst($p["estado"]) ?></span></td>
                <td>
                    <div class="d-flex gap-1">
                        <?php
                        $cambios = Pago::CAMBIOS[$p["estado"]];
                        $idFila = $p["id_pago"];
                        $controlador = "adminPago";
                        require __DIR__ . "/cambio_estado.php";
                        ?>
                        <?php if ($_SESSION["rol"] === "admin" && in_array($p["estado"], ["pendiente", "anulado"], true)): ?>
                            <form method="post" action="<?= e(url("adminPago", "eliminar")) ?>" data-confirmar="¿Eliminar este pago?">
                                <?= campoCsrf() ?>
                                <input type="hidden" name="id" value="<?= $p["id_pago"] ?>">
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$pagos): ?><tr><td colspan="7">No hay pagos con esos filtros.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
