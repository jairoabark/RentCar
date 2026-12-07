<h1><?= e($titulo) ?></h1>
<p class="text-secondary">Seleccione el vehículo, las fechas y el seguro para ver el costo total.</p>

<div class="row g-4">
    <div class="col-lg-8">
        <form class="card card-body formulario-validar" id="formReserva" method="post" action="<?= e(url($controlador, $accion)) ?>" data-reserva="<?= $id ?>" novalidate>
            <?= campoCsrf() ?>
            <input type="hidden" name="id" value="<?= $id ?>">

            <?php if ($controlador === "adminReserva" && $id === 0): ?>
                <div class="mb-3">
                    <label class="form-label" for="cliente">Cliente</label>
                    <select class="form-select" id="cliente" name="id_usuario" required>
                        <option value="">Seleccione un cliente</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c["id_usuario"] ?>" <?= elegido($datos["id_usuario"] ?? "", $c["id_usuario"]) ?>><?= e($c["nombre"] . " " . $c["apellidos"] . " - " . $c["correo"]) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label" for="vehiculo">Vehículo</label>
                <select class="form-select" id="vehiculo" name="id_vehiculo" required>
                    <option value="">Seleccione un vehículo</option>
                    <?php foreach ($vehiculos as $v):
                        $nombre = $v["marca"] . " " . $v["modelo"] . " " . $v["anio"]; ?>
                        <option value="<?= $v["id_vehiculo"] ?>" data-nombre="<?= e($nombre) ?>" data-precio="<?= $v["precio_dia"] ?>" <?= elegido($datos["id_vehiculo"] ?? "", $v["id_vehiculo"]) ?>>
                            <?= e($nombre) ?> - <?= dinero($v["precio_dia"]) ?> por día
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php $minimo = min(date("Y-m-d"), $id > 0 ? $datos["fecha_inicio"] : date("Y-m-d")); ?>
            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label" for="fechaInicio">Fecha de retiro</label>
                    <input class="form-control fecha-inicio" type="date" id="fechaInicio" name="fecha_inicio" min="<?= e($minimo) ?>" value="<?= e($datos["fecha_inicio"] ?? "") ?>" required>
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="fechaFin">Fecha de devolución</label>
                    <input class="form-control fecha-fin" type="date" id="fechaFin" name="fecha_fin" min="<?= e($minimo) ?>" value="<?= e($datos["fecha_fin"] ?? "") ?>" required>
                </div>
                <div class="col-sm-4">
                    <label class="form-label" for="hora">Hora de retiro</label>
                    <input class="form-control" type="time" id="hora" name="hora_retiro" value="<?= e(substr($datos["hora_retiro"] ?? "09:00", 0, 5)) ?>" required>
                </div>
                <?php foreach (["id_sede_retiro" => "Lugar de retiro", "id_sede_devolucion" => "Lugar de devolución"] as $campo => $texto): ?>
                    <div class="col-sm-4">
                        <label class="form-label" for="<?= $campo ?>"><?= $texto ?></label>
                        <select class="form-select" id="<?= $campo ?>" name="<?= $campo ?>" required>
                            <?php foreach ($sedes as $sede): ?>
                                <option value="<?= $sede["id_sede"] ?>" <?= elegido($datos[$campo] ?? "", $sede["id_sede"]) ?>><?= e($sede["nombre"]) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endforeach; ?>
            </div>

            <fieldset class="mb-3">
                <legend class="form-label fs-6">Seguro</legend>
                <?php foreach ($seguros as $i => $s):
                    $marcado = ($datos["id_seguro"] ?? $seguros[0]["id_seguro"]) == $s["id_seguro"]; ?>
                    <div class="form-check opcion">
                        <input class="form-check-input" type="radio" name="id_seguro" id="seguro<?= $i ?>" value="<?= $s["id_seguro"] ?>" data-precio="<?= $s["precio_dia"] ?>" <?= $marcado ? "checked" : "" ?>>
                        <label class="form-check-label" for="seguro<?= $i ?>">
                            <strong><?= e($s["nombre"]) ?> - <?= dinero($s["precio_dia"]) ?> por día</strong><br>
                            <span class="small text-secondary"><?= e($s["descripcion"]) ?></span>
                        </label>
                    </div>
                <?php endforeach; ?>
            </fieldset>

            <div id="respuestaDisponibilidad" role="status"></div>
            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <a class="btn btn-outline-secondary" href="<?= e(url($controlador)) ?>">Volver</a>
                <button class="btn btn-outline-primary" type="button" id="botonDisponibilidad">Consultar disponibilidad</button>
                <button class="btn btn-primary"><?= $id > 0 ? "Guardar cambios" : "Confirmar reserva" ?></button>
            </div>
        </form>
    </div>
    <div class="col-lg-4">
        <aside class="card card-body resumen">
            <h2 class="h5">Resumen</h2>
            <dl class="detalle">
                <dt>Vehículo</dt><dd id="resVehiculo">-</dd>
                <dt>Días</dt><dd id="resDias">0</dd>
                <dt>Alquiler</dt><dd id="resAlquiler">₡0</dd>
                <dt>Seguro</dt><dd id="resSeguro">₡0</dd>
                <dt>Subtotal</dt><dd id="resSubtotal">₡0</dd>
                <dt>IVA (13%)</dt><dd id="resIva">₡0</dd>
                <dt class="fs-5">Total</dt><dd class="fs-5" id="resTotal">₡0</dd>
            </dl>
        </aside>
    </div>
</div>
