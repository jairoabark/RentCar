<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="mb-0">Usuarios</h1>
    <a class="btn btn-warning" href="<?= e(url("adminUsuario", "formulario")) ?>">Registrar usuario</a>
</div>

<form class="row g-2 mb-3" method="get" action="index.php">
    <input type="hidden" name="c" value="adminUsuario">
    <div class="col-sm"><input class="form-control" type="search" name="buscar" placeholder="Nombre o correo" aria-label="Buscar" value="<?= e($buscar) ?>"></div>
    <div class="col-sm">
        <select class="form-select" name="rol" aria-label="Rol">
            <option value="">Todos los roles</option>
            <?php foreach (Usuario::ROLES as $valor => $texto): ?>
                <option value="<?= $valor ?>" <?= elegido($rol, $valor) ?>><?= $texto ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-primary">Filtrar</button></div>
</form>

<div class="card table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Rol</th><th>Estado</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?= e($u["nombre"] . " " . $u["apellidos"]) ?></td>
                <td><?= e($u["correo"]) ?></td>
                <td class="text-nowrap"><?= e($u["telefono"]) ?></td>
                <td><?= Usuario::ROLES[$u["rol"]] ?></td>
                <td><span class="badge <?= $u["activo"] ? "text-bg-success" : "text-bg-secondary" ?>"><?= $u["activo"] ? "Activo" : "Inactivo" ?></span></td>
                <td>
                    <?php if ($u["id_usuario"] === $_SESSION["id_usuario"]): ?>
                        <span class="text-secondary">Su cuenta</span>
                    <?php else: ?>
                        <div class="d-flex gap-1">
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url("adminUsuario", "formulario", ["id" => $u["id_usuario"]])) ?>">Editar</a>
                            <form method="post" action="<?= e(url("adminUsuario", "estado")) ?>">
                                <?= campoCsrf() ?>
                                <input type="hidden" name="id" value="<?= $u["id_usuario"] ?>">
                                <input type="hidden" name="activo" value="<?= $u["activo"] ? 0 : 1 ?>">
                                <button class="btn btn-sm btn-outline-secondary"><?= $u["activo"] ? "Desactivar" : "Activar" ?></button>
                            </form>
                            <form method="post" action="<?= e(url("adminUsuario", "eliminar")) ?>" data-confirmar="¿Eliminar a <?= e($u["nombre"] . " " . $u["apellidos"]) ?>?">
                                <?= campoCsrf() ?>
                                <input type="hidden" name="id" value="<?= $u["id_usuario"] ?>">
                                <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$usuarios): ?><tr><td colspan="6">No hay usuarios con esos filtros.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
