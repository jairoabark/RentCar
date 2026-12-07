<?php
class CatalogoController extends Controlador
{
    // Muestra los vehiculos activos con los filtros elegidos
    public function index(): void
    {
        $filtros = [];
        foreach (["categoria", "transmision", "capacidad", "minimo", "maximo", "inicio", "fin"] as $campo) {
            $filtros[$campo] = texto($_GET, $campo);
        }

        $error = $this->validarFiltros($filtros);
        $this->vista("catalogo/index", [
            "titulo" => "Catálogo de vehículos",
            "menu" => "catalogo",
            "filtros" => $filtros,
            "error" => $error,
            "vehiculos" => $error === "" ? Vehiculo::catalogo($filtros) : [],
        ]);
    }

    private function validarFiltros(array $f): string
    {
        foreach (["minimo", "maximo"] as $campo) {
            if ($f[$campo] !== "" && (!is_numeric($f[$campo]) || $f[$campo] < 0 || $f[$campo] > 1000000)) {
                return "El rango de precios no es válido.";
            }
        }
        if ($f["minimo"] !== "" && $f["maximo"] !== "" && $f["minimo"] > $f["maximo"]) {
            return "El precio mínimo no puede ser mayor que el máximo.";
        }
        if ($f["inicio"] !== "" || $f["fin"] !== "") {
            return Reserva::validarFechas($f["inicio"], $f["fin"]);
        }
        return "";
    }
}
