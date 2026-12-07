<h1>Catálogo de vehículos</h1>
<p class="text-secondary">Indique las fechas para ver solo los vehículos disponibles.</p>

<form class="card card-body mb-4" method="get" action="index.php" id="formFiltros">
    <input type="hidden" name="c" value="catalogo">
    <div class="row g-3">
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="inicio">Retiro</label>
            <input class="form-control fecha-inicio" type="date" id="inicio" name="inicio" min="<?= date("Y-m-d") ?>" value="<?= e($filtros["inicio"]) ?>">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="fin">Devolución</label>
            <input class="form-control fecha-fin" type="date" id="fin" name="fin" min="<?= date("Y-m-d") ?>" value="<?= e($filtros["fin"]) ?>">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="categoria">Categoría</label>
            <select class="form-select" id="categoria" name="categoria">
                <option value="">Todas</option>
                <?php foreach (Vehiculo::CATEGORIAS as $valor => $texto): ?>
                    <option value="<?= $valor ?>" <?= elegido($filtros["categoria"], $valor) ?>><?= $texto ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="transmision">Transmisión</label>
            <select class="form-select" id="transmision" name="transmision">
                <option value="">Todas</option>
                <?php foreach (Vehiculo::TRANSMISIONES as $valor => $texto): ?>
                    <option value="<?= $valor ?>" <?= elegido($filtros["transmision"], $valor) ?>><?= $texto ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="capacidad">Pasajeros</label>
            <select class="form-select" id="capacidad" name="capacidad">
                <option value="">Cualquier cantidad</option>
                <?php foreach ([2, 4, 5, 7, 10] as $cantidad): ?>
                    <option value="<?= $cantidad ?>" <?= elegido($filtros["capacidad"], $cantidad) ?>><?= $cantidad ?> o más</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="minimo">Precio mínimo por día (₡)</label>
            <input class="form-control" type="number" id="minimo" name="minimo" min="0" value="<?= e($filtros["minimo"]) ?>">
        </div>
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="maximo">Precio máximo por día (₡)</label>
            <input class="form-control" type="number" id="maximo" name="maximo" min="0" value="<?= e($filtros["maximo"]) ?>">
        </div>
        <div class="col-sm-6 col-lg-3 boton-alineado d-flex gap-2">
            <button class="btn btn-primary flex-grow-1">Filtrar</button>
            <a class="btn btn-outline-secondary" href="<?= e(url("catalogo")) ?>">Limpiar</a>
        </div>
    </div>
</form>

<?php if ($error !== ""): ?>
    <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php elseif (!$vehiculos): ?>
    <div class="alert alert-info" role="alert">No hay vehículos con esos filtros. Pruebe con otras fechas o un rango de precio más amplio.</div>
<?php else: ?>
    <p><strong><?= count($vehiculos) ?></strong> <?= count($vehiculos) === 1 ? "vehículo encontrado" : "vehículos encontrados" ?></p>
<?php endif; ?>

<div class="row g-4">
    <?php foreach ($vehiculos as $v):
        $empleado = in_array($_SESSION["rol"] ?? "", ["admin", "empleado"], true);
        $enlace = $empleado
            ? url("adminReserva", "formulario", ["vehiculo" => $v["id_vehiculo"]])
            : url("reserva", "nueva", ["vehiculo" => $v["id_vehiculo"], "inicio" => $filtros["inicio"], "fin" => $filtros["fin"]]);
        ?>
        <div class="col-sm-6 col-lg-4">
            <article class="card h-100 vehiculo">
                <img class="card-img-top foto-vehiculo" src="<?= e($v["imagen_url"] ?: "public/img/vehiculo.svg") ?>" alt="<?= e($v["marca"] . " " . $v["modelo"]) ?>">
                <div class="card-body d-flex flex-column">
                    <h2 class="h5"><?= e($v["marca"] . " " . $v["modelo"] . " " . $v["anio"]) ?></h2>
                    <dl class="row small mb-2">
                        <dt class="col-5">Categoría</dt><dd class="col-7 mb-1"><?= Vehiculo::CATEGORIAS[$v["categoria"]] ?></dd>
                        <dt class="col-5">Transmisión</dt><dd class="col-7 mb-1"><?= Vehiculo::TRANSMISIONES[$v["transmision"]] ?></dd>
                        <dt class="col-5">Pasajeros</dt><dd class="col-7 mb-1"><?= $v["capacidad"] ?></dd>
                        <dt class="col-5">Combustible</dt><dd class="col-7 mb-1"><?= Vehiculo::COMBUSTIBLES[$v["combustible"]] ?></dd>
                    </dl>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <span><strong class="fs-5"><?= dinero($v["precio_dia"]) ?></strong> por día</span>
                        <a class="btn btn-warning" href="<?= e($enlace) ?>">Reservar</a>
                    </div>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>
