<?php
// Punto de entrada del sistema. Ejemplo: index.php?c=reserva&a=nueva
date_default_timezone_set("America/Costa_Rica");
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();

require_once "app/core/funciones.php";

// Carga las clases de core, models y controllers cuando se necesitan
spl_autoload_register(function ($clase) {
    foreach (["core", "models", "controllers"] as $carpeta) {
        $archivo = __DIR__ . "/app/$carpeta/$clase.php";
        if (file_exists($archivo)) {
            require_once $archivo;
            return;
        }
    }
});

$controladores = [
    "inicio" => "InicioController",
    "catalogo" => "CatalogoController",
    "contacto" => "ContactoController",
    "cuenta" => "CuentaController",
    "reserva" => "ReservaController",
    "pago" => "PagoController",
    "panel" => "PanelController",
    "adminVehiculo" => "AdminVehiculoController",
    "adminUsuario" => "AdminUsuarioController",
    "adminReserva" => "AdminReservaController",
    "adminPago" => "AdminPagoController",
];

$c = texto($_GET, "c", "inicio");
$a = texto($_GET, "a", "index");

try {
    $clase = $controladores[$c] ?? "";
    $controlador = $clase === "" ? null : new $clase();
    if ($controlador && is_callable([$controlador, $a])) {
        $controlador->$a();
    } else {
        (new InicioController())->noEncontrado();
    }
} catch (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    require "app/views/inicio/error.php";
}
