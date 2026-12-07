<?php
// Reservas del cliente que inicio sesion
class ReservaController extends Controlador
{
    // Mis reservas
    public function index(): void
    {
        $this->exigirRol("cliente");
        $this->vista("reserva/index", [
            "titulo" => "Mis reservas",
            "menu" => "reservas",
            "reservas" => Reserva::porUsuario($_SESSION["id_usuario"]),
        ]);
    }

    public function nueva(): void
    {
        $this->exigirRol("cliente");
        $datos = $_SESSION["formulario"] ?? [
            "id_vehiculo" => texto($_GET, "vehiculo"),
            "fecha_inicio" => texto($_GET, "inicio"),
            "fecha_fin" => texto($_GET, "fin"),
        ];
        unset($_SESSION["formulario"]);
        $this->formulario("Nueva reserva", "crear", $datos, 0);
    }

    // Guarda la reserva y notifica al cliente por correo
    public function crear(): void
    {
        $this->exigirRol("cliente");
        $this->exigirPost();
        $datos = Reserva::leerFormulario();
        $error = Reserva::validar($datos);
        if ($error === "") {
            $id = Reserva::crear($_SESSION["id_usuario"], $datos);
            $error = $id > 0 ? "" : Reserva::textoError($id);
        }
        if ($error !== "") {
            $_SESSION["formulario"] = $datos;
            $this->error($error, "reserva", "nueva");
        }

        $enviado = Correo::reserva(Reserva::porId($id), "Reserva registrada", "Recibimos su solicitud de reserva.");
        $this->mensaje("success", "Reserva RT-$id registrada." . ($enviado ? " Le enviamos los detalles a su correo." : "") . " Elija cómo desea pagar.");
        $this->ir("pago", "index", ["id" => $id]);
    }

    public function editar(): void
    {
        $reserva = $this->buscarPropia((int) texto($_GET, "id"));
        if (!Reserva::sePuedeModificar($reserva)) {
            $this->error(Reserva::textoError(-2), "reserva");
        }
        $this->formulario("Modificar reserva RT-" . $reserva["id_reserva"], "actualizar", $reserva, $reserva["id_reserva"]);
    }

    public function actualizar(): void
    {
        $reserva = $this->buscarPropia((int) texto($_POST, "id"));
        $this->exigirPost();
        $id = $reserva["id_reserva"];
        $datos = Reserva::leerFormulario();

        if (!Reserva::sePuedeModificar($reserva)) {
            $this->error(Reserva::textoError(-2), "reserva");
        }
        $error = Reserva::validar($datos);
        if ($error === "") {
            $codigo = Reserva::modificar($id, $datos);
            $error = $codigo === 1 ? "" : Reserva::textoError($codigo);
        }
        if ($error !== "") {
            $this->error($error, "reserva", "editar", ["id" => $id]);
        }
        Correo::reserva(Reserva::porId($id), "Reserva modificada", "Su reserva se actualizó con estos datos.");
        $this->mensaje("success", "La reserva RT-$id se actualizó.");
        $this->ir("reserva");
    }

    public function cancelar(): void
    {
        $reserva = $this->buscarPropia((int) texto($_GET, "id"));
        if (!Reserva::sePuedeCancelar($reserva)) {
            $this->error("Esta reserva ya no se puede cancelar.", "reserva");
        }
        $this->vista("reserva/cancelar", ["titulo" => "Cancelar reserva", "menu" => "reservas", "reserva" => $reserva]);
    }

    public function confirmarCancelacion(): void
    {
        $reserva = $this->buscarPropia((int) texto($_POST, "id"));
        $this->exigirPost();
        $id = $reserva["id_reserva"];
        $motivo = texto($_POST, "motivo");
        $comentario = mb_substr(texto($_POST, "comentario"), 0, 500);

        if (!in_array($motivo, Reserva::MOTIVOS, true)) {
            $this->error("Seleccione un motivo.", "reserva", "cancelar", ["id" => $id]);
        }
        $detalle = $motivo . ($comentario !== "" ? ": $comentario" : "");
        if (!Reserva::sePuedeCancelar($reserva) || Reserva::cambiarEstado($id, "cancelada", $detalle) !== 1) {
            $this->error("Esta reserva ya no se puede cancelar.", "reserva");
        }
        $texto = "La reserva RT-$id fue cancelada.";
        if ($reserva["estado_pago"] === "pagado") {
            $texto .= " Nuestro equipo tramitará el reembolso.";
        }
        Correo::reserva(Reserva::porId($id), "Reserva cancelada", $texto);
        $this->mensaje("success", $texto);
        $this->ir("reserva");
    }

    // Respuesta en JSON para la consulta de disponibilidad con jQuery
    public function disponibilidad(): void
    {
        $this->exigirRol("cliente", "empleado", "admin");
        $inicio = texto($_GET, "inicio");
        $fin = texto($_GET, "fin");
        $vehiculo = (int) texto($_GET, "vehiculo");
        $excluir = (int) texto($_GET, "reserva");

        $original = $_SESSION["rol"] === "cliente" ? "" : (Reserva::porId($excluir)["fecha_inicio"] ?? "");
        $mensaje = $vehiculo < 1 ? "Seleccione un vehículo." : Reserva::validarFechas($inicio, $fin, $original);
        $disponible = $mensaje === "" && Vehiculo::disponible($vehiculo, $inicio, $fin, $excluir);
        if ($mensaje === "") {
            $mensaje = $disponible ? "El vehículo está disponible en esas fechas." : Reserva::textoError(0);
        }
        header("Content-Type: application/json; charset=UTF-8");
        echo json_encode(["disponible" => $disponible, "mensaje" => $mensaje]);
    }

    private function formulario(string $titulo, string $accion, array $datos, int $id): void
    {
        $this->vista("reserva/formulario", [
            "titulo" => $titulo,
            "menu" => $id === 0 ? "nueva" : "reservas",
            "controlador" => "reserva",
            "accion" => $accion,
            "datos" => $datos,
            "id" => $id,
            "clientes" => [],
            "vehiculos" => Vehiculo::paraReservar($id > 0 ? (int) $datos["id_vehiculo"] : 0),
            "sedes" => Reserva::sedes(),
            "seguros" => Reserva::seguros(),
        ]);
    }

    // Busca una reserva y confirma que sea del cliente
    private function buscarPropia(int $id): array
    {
        $this->exigirRol("cliente");
        $reserva = Reserva::porId($id);
        if (!$reserva || $reserva["id_usuario"] !== $_SESSION["id_usuario"]) {
            $this->error("No se encontró la reserva.", "reserva");
        }
        return $reserva;
    }
}
