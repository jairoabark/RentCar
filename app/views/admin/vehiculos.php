<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="mb-0">Vehículos</h1>
    <a class="btn btn-warning" href="<?= e(url("adminVehiculo", "formulario")) ?>">Registrar vehículo</a>
</div>

<form class="row g-2 mb-3" method="get" action="index.php">
    <input type="hidden" name="c" value="adminVehiculo">
    <div class="col-sm"><input class="form-control" type="search" name="buscar" placeholder="Marca o modelo" aria-label="Buscar" value="<?= e($buscar) ?>"></div>
    <div class="col-sm">
        <select class="form-select" name="categoria" aria-label="Categoría">
            <option value="">Todas las categorías</option>
            <?php foreach (Vehiculo::CATEGORIAS as $valor => $texto): ?>
                <option value="<?= $valor ?>" <?= elegido($categoria, $valor) ?>><?= $texto ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-sm">
        <select class="form-select" name="estado" aria-label="Estado">
            <option value="">Activos e inactivos</option>
            <option value="1" <?= elegido($estado, "1") ?>>Activos</option>
            <option value="0" <?= elegido($estado, "0") ?>>Inactivos</option>
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-primary">Filtrar</button></div>
</form>

<div class="card table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Foto</th><th>Vehículo</th><th>Categoría</th><th>Transmisión</th><th>Precio por día</th><th>Estado</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($vehiculos as $v): ?>
            <tr>
                <td><img class="miniatura foto-vehiculo" src="<?= e($v["imagen_url"] ?: "public/img/vehiculo.svg") ?>" alt=""></td>
                <td><?= e($v["marca"] . " " . $v["modelo"] . " " . $v["anio"]) ?></td>
                <td><?= Vehiculo::CATEGORIAS[$v["categoria"]] ?></td>
                <td><?= Vehiculo::TRANSMISIONES[$v["transmision"]] ?></td>
                <td><?= dinero($v["precio_dia"]) ?></td>
                <td><span class="badge <?= $v["activo"] ? "text-bg-success" : "text-bg-secondary" ?>"><?= $v["activo"] ? "Activo" : "Inactivo" ?></span></td>
                <td>
                    <div class="d-flex gap-1">
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url("adminVehiculo", "formulario", ["id" => $v["id_vehiculo"]])) ?>">Editar</a>
                        <form method="post" action="<?= e(url("adminVehiculo", "estado")) ?>">
                            <?= campoCsrf() ?>
                            <input type="hidden" name="id" value="<?= $v["id_vehiculo"] ?>">
                            <input type="hidden" name="activo" value="<?= $v["activo"] ? 0 : 1 ?>">
                            <button class="btn btn-sm btn-outline-secondary"><?= $v["activo"] ? "Desactivar" : "Activar" ?></button>
                        </form>
                        <form method="post" action="<?= e(url("adminVehiculo", "eliminar")) ?>" data-confirmar="¿Eliminar el <?= e($v["marca"] . " " . $v["modelo"]) ?>?">
                            <?= campoCsrf() ?>
                            <input type="hidden" name="id" value="<?= $v["id_vehiculo"] ?>">
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$vehiculos): ?><tr><td colspan="7">No hay vehículos con esos filtros.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
