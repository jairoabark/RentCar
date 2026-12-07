<section class="portada mb-5">
    <div class="portada-texto">
        <h1>Renta de autos en Costa Rica, sin complicaciones</h1>
        <p class="lead">Elija sus fechas y vea qué vehículos están libres.</p>
        <form class="row g-2 formulario-validar" method="get" action="index.php" novalidate>
            <input type="hidden" name="c" value="catalogo">
            <div class="col-sm-6 col-lg-4">
                <label class="form-label" for="inicio">Retiro</label>
                <input class="form-control fecha-inicio" type="date" id="inicio" name="inicio" min="<?= date("Y-m-d") ?>" required>
            </div>
            <div class="col-sm-6 col-lg-4">
                <label class="form-label" for="fin">Devolución</label>
                <input class="form-control fecha-fin" type="date" id="fin" name="fin" min="<?= date("Y-m-d") ?>" required>
            </div>
            <div class="col-lg-4 boton-alineado">
                <button class="btn btn-warning w-100">Buscar vehículos</button>
            </div>
        </form>
    </div>
</section>

<section class="row g-4 align-items-center mb-5">
    <div class="col-lg-6">
        <h2>Quiénes somos</h2>
        <p>Somos una empresa costarricense dedicada a la renta de vehículos. Nuestro objetivo es que cada cliente tenga una experiencia simple: reservar rápido, recoger el auto sin trámites largos y salir a la carretera con confianza.</p>
        <p>Contamos con una flota moderna y mantenida al día, y un equipo que conoce el país para recomendarle rutas y destinos.</p>
        <ul class="lista-ventajas">
            <li>Vehículos revisados antes de cada entrega</li>
            <li>Seguro básico o completo en todas las reservas</li>
            <li>Atención en español e inglés</li>
        </ul>
    </div>
    <div class="col-lg-6">
        <img class="img-fluid rounded" src="public/img/RutaTica.png" alt="Oficina de Ruta Tica Rent a Car">
    </div>
</section>

<section class="card card-body">
    <h2>Dónde retirar su vehículo</h2>
    <ul class="mb-0">
        <?php foreach ($sedes as $sede): ?>
            <li><?= e($sede["nombre"]) ?></li>
        <?php endforeach; ?>
    </ul>
</section>
