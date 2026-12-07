<?php
// Conexion a MySQL y ejecucion de procedimientos almacenados
class Conexion
{
    private static ?mysqli $bd = null;

    // Abre la conexion una sola vez por solicitud
    private static function abrir(): mysqli
    {
        if (self::$bd === null) {
            $config = require __DIR__ . "/../../config/config.php";
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            self::$bd = new mysqli(
                $config["bd_host"],
                $config["bd_usuario"],
                $config["bd_contrasena"],
                $config["bd_nombre"],
                $config["bd_puerto"]
            );
            self::$bd->set_charset("utf8mb4");
            self::$bd->query("SET time_zone = '-06:00'");
        }
        return self::$bd;
    }

    // Llama un procedimiento y devuelve todas las filas
    public static function listar(string $procedimiento, array $datos = []): array
    {
        $bd = self::abrir();
        $signos = implode(",", array_fill(0, count($datos), "?"));
        $stmt = $bd->prepare("CALL $procedimiento($signos)");
        $stmt->execute($datos);
        $resultado = $stmt->get_result();
        $filas = $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
        while ($stmt->more_results()) {
            $stmt->next_result();
        }
        $stmt->close();
        return $filas;
    }

    // Devuelve solo la primera fila
    public static function fila(string $procedimiento, array $datos = []): ?array
    {
        return self::listar($procedimiento, $datos)[0] ?? null;
    }

    // Devuelve la columna "resultado" de los procedimientos que guardan datos
    public static function resultado(string $procedimiento, array $datos = []): int
    {
        return (int) (self::fila($procedimiento, $datos)["resultado"] ?? 0);
    }
}
