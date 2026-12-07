<?php
// Gestion de pagos. Administradores y empleados
class AdminPagoController extends Controlador
{
    public function index(): void
    {
        $this->exigirRol("admin", "empleado");
        $estado = texto($_GET, "estado");
        $this->vista("admin/pagos", [
            "titulo" => "Pagos",
            "menu" => "adminPago",
            "estado" => $estado,
            "pagos" => Pago::listar($estado),
            "porCobrar" => array_filter(Reserva::listar(), ["Reserva", "sePuedePagar"]),
        ], "admin");
    }

    // Registra un pago recibido en la sucursal
    public function registrar(): void
    {
        $this->exigirRol("admin", "empleado");
        $this->exigirPost();
        $id = (int) texto($_POST, "id_reserva");
        $metodo = texto($_POST, "metodo");
        if (!isset(Pago::METODOS[$metodo])) {
            $this->error("Seleccione el método de pago.", "adminPago");
        }
        if (Pago::registrar($id, $metodo, "sucursal", "pagado", mb_substr(texto($_POST, "referencia"), 0, 30) ?: null) !== 1) {
            $this->error("La reserva ya está pagada o no está activa.", "adminPago");
        }
        Correo::reserva(Reserva::porId($id), "Pago de reserva", "Recibimos su pago. Su reserva está confirmada.");
        $this->mensaje("success", "Pago registrado. La reserva RT-$id quedó confirmada.");
        $this->ir("adminPago");
    }

    public function estado(): void
    {
        $this->exigirRol("admin", "empleado");
        $this->exigirPost();
        $id = (int) texto($_POST, "id");
        $estado = texto($_POST, "estado");
        if (!in_array($estado, Pago::ESTADOS, true) || Pago::cambiarEstado($id, $estado) !== 1) {
            $this->error("Ese cambio de estado no es válido.", "adminPago");
        }
        $pago = Pago::porId($id);
        Correo::reserva(Reserva::porId($pago["id_reserva"]), "Pago de reserva", "El estado de su pago cambió a $estado.");
        $this->mensaje("success", "El pago ahora está $estado.");
        $this->ir("adminPago");
    }

    public function eliminar(): void
    {
        $this->exigirRol("admin");
        $this->exigirPost();
        if (Pago::eliminar((int) texto($_POST, "id")) === 1) {
            $this->mensaje("success", "Pago eliminado.");
        } else {
            $this->mensaje("danger", "Solo se pueden eliminar pagos pendientes o anulados.");
        }
        $this->ir("adminPago");
    }
}
