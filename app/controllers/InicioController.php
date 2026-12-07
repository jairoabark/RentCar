<?php
class InicioController extends Controlador
{
    public function index(): void
    {
        $this->vista("inicio/index", ["titulo" => "Inicio", "menu" => "inicio", "sedes" => Reserva::sedes()]);
    }

    public function noEncontrado(): void
    {
        http_response_code(404);
        $this->vista("inicio/no_encontrado", ["titulo" => "Página no encontrada", "menu" => ""]);
    }
}
