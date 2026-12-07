<h1>Pagar reserva</h1>
<div class="row g-4">
    <div class="col-lg-8">
        <form class="card card-body formulario-validar" id="formPago" method="post" action="<?= e(url("pago", "procesar")) ?>" autocomplete="off" novalidate>
            <?= campoCsrf() ?>
            <input type="hidden" name="id" value="<?= $reserva["id_reserva"] ?>">

            <div class="form-check opcion">
                <input class="form-check-input" type="radio" name="forma" id="formaLinea" value="linea" checked>
                <label class="form-check-label" for="formaLinea"><strong>Pagar en línea</strong><br><span class="small text-secondary">Tarjeta de crédito o débito. La reserva queda confirmada de inmediato.</span></label>
            </div>
            <div class="form-check opcion">
                <input class="form-check-input" type="radio" name="forma" id="formaSucursal" value="sucursal">
                <label class="form-check-label" for="formaSucursal"><strong>Pagar en la sucursal</strong><br><span class="small text-secondary">Al retirar el vehículo, con efectivo o tarjeta.</span></label>
            </div>

            <div id="pagoLinea" class="mt-3">
                <div class="alert alert-warning">Pago simulado para el proyecto del curso. No use una tarjeta real. Número de prueba: 4242 4242 4242 4242.</div>
                <div class="mb-3">
                    <label class="form-label" for="titular">Nombre del titular</label>
                    <input class="form-control" type="text" id="titular" name="titular" maxlength="100" required>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="numero">Número de tarjeta</label>
                        <input class="form-control" type="text" id="numero" name="numero" inputmode="numeric" maxlength="19" placeholder="0000 0000 0000 0000" required>
                    </div>
                    <div class="col-6 col-sm-3">
                        <label class="form-label" for="vence">Vence</label>
                        <input class="form-control" type="text" id="vence" name="vence" inputmode="numeric" maxlength="5" placeholder="MM/AA" required>
                    </div>
                    <div class="col-6 col-sm-3">
                        <label class="form-label" for="cvv">CVV</label>
                        <input class="form-control" type="password" id="cvv" name="cvv" inputmode="numeric" maxlength="3" required>
                    </div>
                </div>
            </div>

            <div id="pagoSucursal" class="mt-3 d-none">
                <label class="form-label" for="metodo">Método de pago</label>
                <select class="form-select" id="metodo" name="metodo" required disabled>
                    <option value="efectivo">Efectivo</option>
                    <option value="tarjeta">Tarjeta de crédito o débito</option>
                </select>
            </div>

            <div class="d-flex gap-2 justify-content-end mt-4">
                <a class="btn btn-outline-secondary" href="<?= e(url("reserva")) ?>">Pagar después</a>
                <button class="btn btn-primary" id="botonPagar">Pagar <?= dinero($reserva["precio_total"]) ?></button>
            </div>
        </form>
    </div>
    <div class="col-lg-4"><?php require __DIR__ . "/../reserva/detalle.php"; ?></div>
</div>
