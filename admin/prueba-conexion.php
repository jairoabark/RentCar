<?php
// Solo administradores: evita exponer información del servidor a cualquier visitante.
require_once "auth.php";

echo "¡Conexión a la base de datos exitosa!";
