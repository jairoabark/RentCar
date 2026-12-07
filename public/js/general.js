$(function () {
    // Pide confirmacion antes de enviar los formularios con data-confirmar
    let formularioPendiente = null;

    $("form[data-confirmar]").on("submit", function (evento) {
        if (evento.isDefaultPrevented()) {
            return;
        }
        evento.preventDefault();
        formularioPendiente = this;
        $("#textoConfirmar").text($(this).data("confirmar"));
        bootstrap.Modal.getOrCreateInstance("#modalConfirmar").show();
    });

    $("#botonConfirmar").on("click", function () {
        $(this).prop("disabled", true);
        formularioPendiente.submit();
    });

    // Si la foto de un vehiculo no carga, muestra la imagen de respaldo
    function usarRespaldo() {
        $(this).off("error").attr("src", "public/img/vehiculo.svg");
    }

    $(".foto-vehiculo").on("error", usarRespaldo).each(function () {
        if (this.complete && this.naturalWidth === 0) {
            usarRespaldo.call(this);
        }
    });

    // La devolucion debe ser al menos un dia despues del retiro
    $(".fecha-inicio").on("change", function () {
        if (this.value === "") {
            return;
        }
        const siguiente = new Date(this.value);
        siguiente.setUTCDate(siguiente.getUTCDate() + 1);
        const minimo = siguiente.toISOString().substring(0, 10);
        const fin = $(this).closest("form").find(".fecha-fin");
        fin.attr("min", minimo);
        if (fin.val() !== "" && fin.val() < minimo) {
            fin.val(minimo).trigger("change");
        }
    });
});
