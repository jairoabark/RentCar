<?php
// Mantenimiento de vehiculos. Solo administradores
class AdminVehiculoController extends Controlador
{
    public function index(): void
    {
        $this->exigirRol("admin");
        $buscar = texto($_GET, "buscar");
        $categoria = texto($_GET, "categoria");
        $estado = in_array(texto($_GET, "estado"), ["0", "1"], true) ? texto($_GET, "estado") : "";
        $this->vista("admin/vehiculos", [
            "titulo" => "Vehículos",
            "menu" => "adminVehiculo",
            "buscar" => $buscar,
            "categoria" => $categoria,
            "estado" => $estado,
            "vehiculos" => Vehiculo::listar($buscar, $categoria, $estado),
        ], "admin");
    }

    // Formulario para registrar o modificar
    public function formulario(): void
    {
        $this->exigirRol("admin");
        $id = (int) texto($_GET, "id");
        $vehiculo = $id > 0 ? Vehiculo::porId($id) : ["activo" => 1, "capacidad" => 5, "anio" => date("Y")];
        if (!$vehiculo) {
            $this->error("El vehículo no existe.", "adminVehiculo");
        }
        $vehiculo = array_merge($vehiculo, $_SESSION["formulario"] ?? []);
        unset($_SESSION["formulario"]);
        $this->vista("admin/vehiculo_formulario", [
            "titulo" => $id > 0 ? "Modificar vehículo" : "Registrar vehículo",
            "menu" => "adminVehiculo",
            "id" => $id,
            "v" => $vehiculo,
        ], "admin");
    }

    public function guardar(): void
    {
        $this->exigirRol("admin");
        $this->exigirPost();
        $id = (int) texto($_POST, "id");
        $datos = [
            "marca" => texto($_POST, "marca"),
            "modelo" => texto($_POST, "modelo"),
            "anio" => (int) texto($_POST, "anio"),
            "categoria" => texto($_POST, "categoria"),
            "transmision" => texto($_POST, "transmision"),
            "capacidad" => (int) texto($_POST, "capacidad"),
            "combustible" => texto($_POST, "combustible"),
            "precio_dia" => texto($_POST, "precio_dia"),
            "imagen_url" => texto($_POST, "imagen_url"),
            "activo" => texto($_POST, "activo") === "0" ? 0 : 1,
        ];

        $error = Vehiculo::validar($datos);
        if ($error !== "") {
            $_SESSION["formulario"] = $datos;
            $this->error($error, "adminVehiculo", "formulario", $id > 0 ? ["id" => $id] : []);
        }
        Vehiculo::guardar($id, $datos);
        $this->mensaje("success", "El vehículo se guardó correctamente.");
        $this->ir("adminVehiculo");
    }

    // Activa o desactiva un vehiculo
    public function estado(): void
    {
        $this->exigirRol("admin");
        $this->exigirPost();
        $activo = texto($_POST, "activo") === "1" ? 1 : 0;
        Vehiculo::cambiarEstado((int) texto($_POST, "id"), $activo);
        $this->mensaje("success", $activo ? "Vehículo activado." : "Vehículo desactivado. Ya no aparece en el catálogo.");
        $this->ir("adminVehiculo");
    }

    public function eliminar(): void
    {
        $this->exigirRol("admin");
        $this->exigirPost();
        if (Vehiculo::eliminar((int) texto($_POST, "id")) === 1) {
            $this->mensaje("success", "Vehículo eliminado.");
        } else {
            $this->mensaje("warning", "El vehículo tiene reservas, por eso se desactivó en lugar de eliminarse.");
        }
        $this->ir("adminVehiculo");
    }
}
