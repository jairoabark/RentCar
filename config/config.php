<?php
// Configuracion general. Los valores propios de cada computadora van en config.local.php
$config = [
    "bd_host" => "127.0.0.1",
    "bd_puerto" => 3306,
    "bd_usuario" => "root",
    "bd_contrasena" => "",
    "bd_nombre" => "ruta_tica_rent_car",

    "url_base" => "http://localhost/RentCar/",

    "smtp_host" => "smtp.gmail.com",
    "smtp_puerto" => 587,
    "smtp_usuario" => "",
    "smtp_contrasena" => "",
];

if (file_exists(__DIR__ . "/config.local.php")) {
    $config = array_merge($config, require __DIR__ . "/config.local.php");
}

return $config;
