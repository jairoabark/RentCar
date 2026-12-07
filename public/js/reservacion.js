$(function () {
    const formulario = $("#formReserva");
    if (formulario.length === 0) {
        return;
    }

    const IVA = 0.13;

    function formatoDinero(monto) {
        return "₡" + Math.round(monto).toString().replace(/\B(?=(\d{3})+$)/g, " ");
    }

    function obtenerDias() {
        const inicio = new Date($("#fechaInicio").val());
        const fin = new Date($("#fechaFin").val());
        const dias = (fin - inicio) / (1000 * 60 * 60 * 24);
        return dias > 0 ? dias : 0;
    }

    // Muestra el costo estimado. El total oficial lo calcula la base de datos
    function calcularTotal() {
        const vehiculo = $("#vehiculo option:selected");
        const dias = obtenerDias();
        const alquiler = (Number(vehiculo.data("precio")) || 0) * dias;
        const seguro = Number($("input[name=id_seguro]:checked").data("precio")) * dias;
        const subtotal = alquiler + seguro;

        $("#resVehiculo").text(vehiculo.data("nombre") || "-");
        $("#resDias").text(dias);
        $("#resAlquiler").text(formatoDinero(alquiler));
        $("#resSeguro").text(formatoDinero(seguro));
        $("#resSubtotal").text(formatoDinero(subtotal));
        $("#resIva").text(formatoDinero(subtotal * IVA));
        $("#resTotal").text(formatoDinero(subtotal * (1 + IVA)));
    }

    function mostrarRespuesta(texto, tipo) {
        $("#respuestaDisponibilidad").attr("class", "alert alert-" + tipo).text(texto);
    }

    // Consulta en el servidor si el vehiculo esta libre
    $("#botonDisponibilidad").on("click", function () {
        $.getJSON("index.php", {
            c: "reserva",
            a: "disponibilidad",
            vehiculo: $("#vehiculo").val(),
            inicio: $("#fechaInicio").val(),
            fin: $("#fechaFin").val(),
            reserva: formulario.data("reserva")
        }).done(function (respuesta) {
            mostrarRespuesta(respuesta.mensaje, respuesta.disponible ? "success" : "danger");
        }).fail(function () {
            mostrarRespuesta("No se pudo consultar. Recargue la página e inténtelo de nuevo.", "danger");
        });
    });

    formulario.on("change", "input, select", function () {
        $("#respuestaDisponibilidad").removeClass().empty();
        calcularTotal();
    });

    calcularTotal();
});
