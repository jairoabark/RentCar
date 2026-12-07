<h1><?= e($titulo) ?></h1>
<form class="card card-body formulario-validar" method="post" action="<?= e(url("adminVehiculo", "guardar")) ?>" novalidate>
    <?= campoCsrf() ?>
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="row g-3">
        <div class="col-sm-6 col-lg-4">
            <label class="form-label" for="marca">Marca</label>
            <input class="form-control" type="text" id="marca" name="marca" maxlength="50" value="<?= e($v["marca"] ?? "") ?>" required>
        </div>
        <div class="col-sm-6 col-lg-4">
            <label class="form-label" for="modelo">Modelo</label>
            <input class="form-control" type="text" id="modelo" name="modelo" maxlength="50" value="<?= e($v["modelo"] ?? "") ?>" required>
        </div>
        <div class="col-sm-6 col-lg-4">
            <label class="form-label" for="anio">Año</label>
            <input class="form-control" type="number" id="anio" name="anio" min="1990" max="<?= date("Y") + 1 ?>" value="<?= e($v["anio"]) ?>" required>
        </div>
        <?php
        $listas = [
            "categoria" => ["Categoría", Vehiculo::CATEGORIAS],
            "transmision" => ["Transmisión", Vehiculo::TRANSMISIONES],
            "combustible" => ["Combustible", Vehiculo::COMBUSTIBLES],
        ];
        foreach ($listas as $campo => [$etiqueta, $opciones]): ?>
            <div class="col-sm-6 col-lg-4">
                <label class="form-label" for="<?= $campo ?>"><?= $etiqueta ?></label>
                <select class="form-select" id="<?= $campo ?>" name="<?= $campo ?>" required>
                    <?php foreach ($opciones as $valor => $texto): ?>
                        <option value="<?= $valor ?>" <?= elegido($v[$campo] ?? "", $valor) ?>><?= $texto ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endforeach; ?>
        <div class="col-sm-6 col-lg-4">
            <label class="form-label" for="capacidad">Pasajeros</label>
            <input class="form-control" type="number" id="capacidad" name="capacidad" min="1" max="30" value="<?= e($v["capacidad"]) ?>" required>
        </div>
        <div class="col-sm-6 col-lg-4">
            <label class="form-label" for="precio">Precio por día (₡)</label>
            <input class="form-control" type="number" id="precio" name="precio_dia" min="1" max="1000000" step="0.01" value="<?= e($v["precio_dia"] ?? "") ?>" required>
        </div>
        <div class="col-sm-6 col-lg-4">
            <label class="form-label" for="activo">Estado</label>
            <select class="form-select" id="activo" name="activo">
                <option value="1" <?= elegido($v["activo"], 1) ?>>Activo</option>
                <option value="0" <?= elegido($v["activo"], 0) ?>>Inactivo</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label" for="imagen">Dirección de la imagen (opcional)</label>
            <input class="form-control" type="url" id="imagen" name="imagen_url" maxlength="500" placeholder="https://" value="<?= e($v["imagen_url"] ?? "") ?>">
        </div>
    </div>
    <div class="d-flex gap-2 justify-content-end mt-4">
        <a class="btn btn-outline-secondary" href="<?= e(url("adminVehiculo")) ?>">Volver</a>
        <button class="btn btn-primary">Guardar vehículo</button>
    </div>
</form>
