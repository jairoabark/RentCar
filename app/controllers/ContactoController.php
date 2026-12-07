<?php
// Servicio al cliente: informacion de contacto y formulario Escribenos
class ContactoController extends Controlador
{
    public function index(): void
    {
        $datos = $_SESSION["formulario"] ?? [];
        unset($_SESSION["formulario"]);
        $this->vista("contacto/index", [
            "titulo" => "Contacto",
            "menu" => "contacto",
            "datos" => $datos,
            "sedes" => Reserva::sedes(),
        ]);
    }

    // Envia la consulta al correo de la empresa
    public function enviar(): void
    {
        $this->exigirPost();
        $datos = [
            "nombre" => texto($_POST, "nombre"),
            "correo" => texto($_POST, "correo"),
            "consulta" => texto($_POST, "consulta"),
        ];

        $error = "";
        if ($datos["nombre"] === "" || mb_strlen($datos["nombre"]) > 100) {
            $error = "Escriba su nombre.";
        } elseif (!filter_var($datos["correo"], FILTER_VALIDATE_EMAIL)) {
            $error = "El correo electrónico no es válido.";
        } elseif ($datos["consulta"] === "" || mb_strlen($datos["consulta"]) > 1000) {
            $error = "Escriba su consulta, con un máximo de 1000 caracteres.";
        } elseif (!Correo::contacto($datos)) {
            $error = "No se pudo enviar su consulta. Inténtelo de nuevo más tarde.";
        }
        if ($error !== "") {
            $_SESSION["formulario"] = $datos;
            $this->error($error, "contacto");
        }
        $this->mensaje("success", "Recibimos su consulta. Le responderemos al correo que indicó.");
        $this->ir("contacto");
    }
}
