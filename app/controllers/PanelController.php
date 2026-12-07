<?php
// Pantalla principal de administradores y empleados
class PanelController extends Controlador
{
    public function index(): void
    {
        $this->exigirRol("admin", "empleado");
        $this->vista("admin/panel", [
            "titulo" => "Panel principal",
            "menu" => "panel",
            "resumen" => Panel::resumen(),
            "masAlquilados" => Panel::masAlquilados(),
            "recientes" => array_slice(Reserva::listar(), 0, 5),
        ], "admin");
    }
}
