<?php
// Gestion de todas las reservas. Administradores y empleados
class AdminReservaController extends Controlador
{
    public function index(): void
    {
        $this->exigirRol("admin", "empleado");
        $buscar = texto($_GET, "buscar");
        $estado = texto($_GET, "estado");
        $this->vista("admin/reservas", [
            "titulo" => "Reservas",
            "menu" => "adminReserva",
            "buscar" => $buscar,
            "estado" => $estado,
            "reservas" => Reserva::listar($buscar, $estado),
        ], "admin");
    }

    // Formulario para crear una reserva a nombre de un cliente o modificarla
    public function formulario(): void
    {
        $this->exigirRol("admin", "empleado");
        $id = (int) texto($_GET, "id");
        $datos = $id > 0 ? Reserva::porId($id) : ["id_vehiculo" => texto($_GET, "vehiculo")];
        if (!$datos) {
            $this->error("La reserva no existe.", "adminReserva");
        }
        if ($id > 0 && (!Reserva::sePuedePagar($datos))) {
            $this->error(Reserva::textoError(-2), "adminReserva");
        }
        $vehiculos = Vehiculo::paraReservar($id > 0 ? $datos["id_vehiculo"] : 0);
        $datos = array_merge($datos, $_SESSION["formulario"] ?? []);
        unset($_SESSION["formulario"]);
        $clientes = array_filter(Usuario::listar("", "cliente"), fn($u) => $u["activo"]);

        $this->vista("reserva/formulario", [
            "titulo" => $id > 0 ? "Modificar reserva RT-$id" : "Registrar reserva",
            "menu" => "adminReserva",
            "controlador" => "adminReserva",
            "accion" => "guardar",
            "datos" => $datos,
            "id" => $id,
            "clientes" => $id > 0 ? [] : $clientes,
            "vehiculos" => $vehiculos,
            "sedes" => Reserva::sedes(),
            "seguros" => Reserva::seguros(),
        ], "admin");
    }

    public function guardar(): void
    {
        $this->exigirRol("admin", "empleado");
        $this->exigirPost();
        $id = (int) texto($_POST, "id");
        $reserva = Reserva::porId($id);
        $datos = Reserva::leerFormulario();
        $error = Reserva::validar($datos, $reserva["fecha_inicio"] ?? "");

        if ($error === "" && $id > 0) {
            $codigo = Reserva::modificar($id, $datos);
            $error = $codigo === 1 ? "" : Reserva::textoError($codigo);
        } elseif ($error === "") {
            $cliente = Usuario::porId((int) texto($_POST, "id_usuario"));
            if (!$cliente || $cliente["rol"] !== "cliente" || !$cliente["activo"]) {
                $error = "Seleccione un cliente.";
            } else {
                $codigo = Reserva::crear($cliente["id_usuario"], $datos);
                $error = $codigo > 0 ? "" : Reserva::textoError($codigo);
            }
        }
        if ($error !== "") {
            $_SESSION["formulario"] = array_merge($datos, ["id_usuario" => (int) texto($_POST, "id_usuario")]);
            $this->error($error, "adminReserva", "formulario", $id > 0 ? ["id" => $id] : []);
        }

        $id = $id > 0 ? $id : $codigo;
        Correo::reserva(Reserva::porId($id), $reserva ? "Reserva modificada" : "Reserva registrada", "Estos son los datos de su reserva.");
        $this->mensaje("success", "La reserva RT-$id se guardó correctamente.");
        $this->ir("adminReserva");
    }

    // Cambia el estado y avisa al cliente por correo
    public function estado(): void
    {
        $this->exigirRol("admin", "empleado");
        $this->exigirPost();
        $id = (int) texto($_POST, "id");
        $estado = texto($_POST, "estado");
        if (!in_array($estado, Reserva::ESTADOS, true)) {
            $this->error("Seleccione un estado.", "adminReserva");
        }
        $motivo = $estado === "cancelada" ? "Cancelada por la empresa" : null;
        $codigo = Reserva::cambiarEstado($id, $estado, $motivo);
        if ($codigo === 0) {
            $this->error("No se puede reactivar: las fechas ya pasaron o el vehículo no está libre.", "adminReserva");
        }
        if ($codigo !== 1) {
            $this->error("Ese cambio de estado no es válido.", "adminReserva");
        }
        Correo::reserva(Reserva::porId($id), "Reserva $estado", "El estado de su reserva cambió a $estado.");
        $this->mensaje("success", "La reserva RT-$id ahora está $estado.");
        $this->ir("adminReserva");
    }

    public function eliminar(): void
    {
        $this->exigirRol("admin");
        $this->exigirPost();
        if (Reserva::eliminar((int) texto($_POST, "id")) === 1) {
            $this->mensaje("success", "Reserva eliminada.");
        } else {
            $this->mensaje("danger", "La reserva tiene pagos registrados. Cancélela en lugar de eliminarla.");
        }
        $this->ir("adminReserva");
    }
}
