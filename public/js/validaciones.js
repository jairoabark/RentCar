$(function () {
    // Da formato 8888-8888 al telefono
    $(".campo-telefono").on("input", function () {
        const numeros = this.value.replace(/\D/g, "").substring(0, 8);
        this.value = numeros.length > 4 ? numeros.substring(0, 4) + "-" + numeros.substring(4) : numeros;
    });

    // Devuelve el mensaje de error de un campo o un texto vacio
    function obtenerError(campo) {
        const valor = $.trim(campo.value);

        if (campo.required && valor === "") {
            return "Este campo es obligatorio.";
        }
        if (valor === "") {
            return "";
        }
        if (campo.type === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valor)) {
            return "Escriba un correo válido, por ejemplo nombre@correo.com.";
        }
        if ($(campo).hasClass("campo-telefono") && !/^[2-8]\d{3}-\d{4}$/.test(valor)) {
            return "Use el formato 8888-8888.";
        }
        if ($(campo).hasClass("campo-contrasena") && !/^(?=.*[A-Za-z])(?=.*\d).{8,}$/.test(campo.value)) {
            return "Use al menos 8 caracteres, con letras y números.";
        }
        if ($(campo).hasClass("campo-confirmar") && campo.value !== $(campo.form).find(".campo-contrasena").val()) {
            return "Las contraseñas no coinciden.";
        }
        if (campo.id === "numero" && !/^(\d{4} ){3}\d{4}$/.test(valor)) {
            return "Escriba los 16 dígitos de la tarjeta.";
        }
        if (campo.id === "vence" && !/^(0[1-9]|1[0-2])\/\d{2}$/.test(valor)) {
            return "Use el formato MM/AA.";
        }
        if (campo.id === "cvv" && !/^\d{3}$/.test(valor)) {
            return "Escriba los 3 dígitos.";
        }
        if (campo.validity.rangeUnderflow) {
            return campo.type === "date" ? "La fecha es anterior a la permitida." : "El valor mínimo es " + campo.min + ".";
        }
        if (campo.validity.rangeOverflow) {
            return "El valor máximo es " + campo.max + ".";
        }
        return campo.checkValidity() ? "" : "Revise este dato.";
    }

    // Marca el campo con los estilos de Bootstrap
    function validarCampo(campo) {
        const error = obtenerError(campo);
        $(campo).toggleClass("is-invalid", error !== "").siblings(".invalid-feedback").remove();
        if (error !== "") {
            $("<div>").addClass("invalid-feedback").text(error).insertAfter(campo);
        }
        return error === "";
    }

    $(".formulario-validar").each(function () {
        const formulario = $(this);
        const campos = "input:not([type=hidden], [type=radio]):enabled, select:enabled, textarea:enabled";

        // Quita el error mientras la persona corrige el dato
        formulario.on("input", ".is-invalid", function () {
            validarCampo(this);
        });

        this.addEventListener("submit", function (evento) {
            const invalidos = formulario.find(campos).filter(function () {
                return !validarCampo(this);
            });
            if (invalidos.length > 0) {
                evento.preventDefault();
                evento.stopImmediatePropagation();
                invalidos.first().trigger("focus");
            }
        }, true);
    });
});
