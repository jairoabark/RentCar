<?php
class Vehiculo
{
    const CATEGORIAS = ["Economico" => "Económico", "Sedan" => "Sedán", "SUV" => "SUV", "Pickup" => "Pick-up", "Microbus" => "Microbús"];
    const TRANSMISIONES = ["Automatica" => "Automática", "Manual" => "Manual"];
    const COMBUSTIBLES = ["Gasolina" => "Gasolina", "Diesel" => "Diésel", "Hibrido" => "Híbrido", "Electrico" => "Eléctrico"];

    // Vehiculos activos segun los filtros del cliente
    public static function catalogo(array $f = []): array
    {
        return Conexion::listar("sp_vehiculo_catalogo", [
            $f["categoria"] ?? "",
            $f["transmision"] ?? "",
            (int) ($f["capacidad"] ?? 0),
            ($f["minimo"] ?? "") === "" ? null : (float) $f["minimo"],
            ($f["maximo"] ?? "") === "" ? null : (float) $f["maximo"],
            ($f["inicio"] ?? "") ?: null,
            ($f["fin"] ?? "") ?: null,
        ]);
    }

    // Vehiculos activos, mas el que ya tenia la reserva aunque este inactivo
    public static function paraReservar(int $actual = 0): array
    {
        $vehiculos = self::catalogo();
        if ($actual > 0 && !in_array($actual, array_column($vehiculos, "id_vehiculo"))) {
            $vehiculos[] = self::porId($actual);
        }
        return $vehiculos;
    }

    public static function listar(string $buscar, string $categoria, string $estado): array
    {
        return Conexion::listar("sp_vehiculo_listar", [$buscar, $categoria, $estado]);
    }

    public static function porId(int $id): ?array
    {
        return Conexion::fila("sp_vehiculo_por_id", [$id]);
    }

    // Crea el vehiculo si el id es 0, si no lo actualiza
    public static function guardar(int $id, array $d): void
    {
        Conexion::listar("sp_vehiculo_guardar", [
            $id, $d["marca"], $d["modelo"], $d["anio"], $d["categoria"], $d["transmision"], $d["capacidad"],
            $d["combustible"], $d["precio_dia"], $d["imagen_url"] ?: null, $d["activo"],
        ]);
    }

    public static function cambiarEstado(int $id, int $activo): void
    {
        Conexion::listar("sp_vehiculo_estado", [$id, $activo]);
    }

    // Devuelve 0 si tiene reservas y solo se desactivo
    public static function eliminar(int $id): int
    {
        return Conexion::resultado("sp_vehiculo_eliminar", [$id]);
    }

    public static function disponible(int $id, string $inicio, string $fin, int $excluir = 0): bool
    {
        return Conexion::resultado("sp_vehiculo_ocupado", [$id, $inicio, $fin, $excluir]) === 0;
    }

    // Revisa los datos del formulario. Devuelve el error o un texto vacio
    public static function validar(array $d): string
    {
        if ($d["marca"] === "" || $d["modelo"] === "" || mb_strlen($d["marca"]) > 50 || mb_strlen($d["modelo"]) > 50) {
            return "La marca y el modelo son obligatorios.";
        }
        if ($d["anio"] < 1990 || $d["anio"] > date("Y") + 1) {
            return "El año no es válido.";
        }
        if (!isset(self::CATEGORIAS[$d["categoria"]], self::TRANSMISIONES[$d["transmision"]], self::COMBUSTIBLES[$d["combustible"]])) {
            return "Revise la categoría, la transmisión y el combustible.";
        }
        if ($d["capacidad"] < 1 || $d["capacidad"] > 30) {
            return "La capacidad debe estar entre 1 y 30 pasajeros.";
        }
        if (!is_numeric($d["precio_dia"]) || $d["precio_dia"] < 1 || $d["precio_dia"] > 1000000) {
            return "El precio por día debe estar entre ₡1 y ₡1 000 000.";
        }
        if ($d["imagen_url"] !== "" && (strlen($d["imagen_url"]) > 500 || !preg_match('#^https?://#i', $d["imagen_url"]))) {
            return "La dirección de la imagen debe empezar con http:// o https://.";
        }
        return "";
    }
}
