$(function () {
    const formulario = $("#formPago");
    if (formulario.length === 0) {
        return;
    }

    const textoPagar = $("#botonPagar").text();

    // Muestra los campos segun la forma de pago elegida
    $("input[name=forma]").on("change", function () {
        const enLinea = $("#formaLinea").is(":checked");
        $("#pagoLinea").toggleClass("d-none", !enLinea).find("input").prop("disabled", !enLinea);
        $("#pagoSucursal").toggleClass("d-none", enLinea).find("select").prop("disabled", enLinea);
        $("#botonPagar").text(enLinea ? textoPagar : "Confirmar pago en sucursal");
    }).first().trigger("change");

    // Separa el numero de tarjeta en grupos de cuatro
    $("#numero").on("input", function () {
        const numeros = this.value.replace(/\D/g, "").substring(0, 16);
        this.value = numeros.replace(/(\d{4})(?=\d)/g, "$1 ");
    });

    $("#vence").on("input", function () {
        const numeros = this.value.replace(/\D/g, "").substring(0, 4);
        this.value = numeros.length > 2 ? numeros.substring(0, 2) + "/" + numeros.substring(2) : numeros;
    });

    $("#cvv").on("input", function () {
        this.value = this.value.replace(/\D/g, "");
    });
});
