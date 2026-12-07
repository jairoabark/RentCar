<?php
// Pago de la reserva por parte del cliente. El cobro en linea es simulado
class PagoController extends Controlador
{
    public function index(): void
    {
        $reserva = $this->buscarPorPagar((int) texto($_GET, "id"));
        $this->vista("pago/index", ["titulo" => "Pagar reserva", "menu" => "reservas", "reserva" => $reserva]);
    }

    public function procesar(): void
    {
        $reserva = $this->buscarPorPagar((int) texto($_POST, "id"));
        $this->exigirPost();
        $id = $reserva["id_reserva"];

        if (texto($_POST, "forma") === "linea") {
            $numero = str_replace(" ", "", texto($_POST, "numero"));
            $error = Pago::validarTarjeta(texto($_POST, "titular"), $numero, texto($_POST, "vence"), texto($_POST, "cvv"));
            if ($error !== "") {
                $this->error($error, "pago", "index", ["id" => $id]);
            }
            $registrado = Pago::registrar($id, "tarjeta", "linea", "pagado", "Tarjeta **** " . substr($numero, -4));
            $texto = "Pago recibido. Su reserva RT-$id está confirmada.";
        } else {
            $metodo = texto($_POST, "metodo");
            if (!in_array($metodo, ["efectivo", "tarjeta"], true)) {
                $this->error("Seleccione cómo pagará en la sucursal.", "pago", "index", ["id" => $id]);
            }
            $registrado = Pago::registrar($id, $metodo, "sucursal", "pendiente");
            $texto = "Listo. Pagará la reserva RT-$id en la sucursal al retirar el vehículo.";
        }

        if ($registrado !== 1) {
            $this->error("La reserva ya está pagada o no está activa.", "reserva");
        }
        Correo::reserva(Reserva::porId($id), "Pago de reserva", $texto);
        $this->mensaje("success", $texto);
        $this->ir("reserva");
    }

    // Busca una reserva del cliente que todavia se pueda pagar
    private function buscarPorPagar(int $id): array
    {
        $this->exigirRol("cliente");
        $reserva = Reserva::porId($id);
        if (!$reserva || $reserva["id_usuario"] !== $_SESSION["id_usuario"] || !Reserva::sePuedePagar($reserva)) {
            $this->error("La reserva no existe o ya no se puede pagar.", "reserva");
        }
        return $reserva;
    }
}
