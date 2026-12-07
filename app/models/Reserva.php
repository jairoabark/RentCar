<?php
class Reserva
{
    const ESTADOS = ["pendiente", "confirmada", "cancelada", "finalizada"];

    // Estados a los que puede pasar una reserva
    const CAMBIOS = [
        "pendiente" => ["confirmada", "cancelada"],
        "confirmada" => ["finalizada", "cancelada"],
        "cancelada" => ["pendiente"],
        "finalizada" => [],
    ];

    const MOTIVOS = ["Cambié mis planes de viaje", "Encontré un mejor precio", "Necesito otro tipo de vehículo", "Otro"];

    public static function sedes(): array
    {
        return Conexion::listar("sp_sede_listar");
    }

    public static function seguros(): array
    {
        return Conexion::listar("sp_seguro_listar");
    }

    public static function listar(string $buscar = "", string $estado = ""): array
    {
        return Conexion::listar("sp_reserva_listar", [0, 0, $buscar, $estado]);
    }

    public static function porUsuario(int $idUsuario): array
    {
        return Conexion::listar("sp_reserva_listar", [0, $idUsuario, "", ""]);
    }

    public static function porId(int $id): ?array
    {
        return $id > 0 ? Conexion::fila("sp_reserva_listar", [$id, 0, "", ""]) : null;
    }

    // Devuelve el id nuevo, 0 si esta ocupado o -1 si el vehiculo no existe
    public static function crear(int $idUsuario, array $d): int
    {
        return Conexion::resultado("sp_reserva_crear", array_merge([$idUsuario], self::valores($d)));
    }

    // Devuelve 1, 0 si esta ocupado, -1 si el vehiculo no existe o -2 si no se puede modificar
    public static function modificar(int $id, array $d): int
    {
        return Conexion::resultado("sp_reserva_modificar", array_merge([$id], self::valores($d)));
    }

    // Devuelve 1, 0 si el vehiculo ya no esta libre o -2 si el cambio no es valido
    public static function cambiarEstado(int $id, string $estado, ?string $motivo = null): int
    {
        return Conexion::resultado("sp_reserva_estado", [$id, $estado, $motivo]);
    }

    public static function eliminar(int $id): int
    {
        return Conexion::resultado("sp_reserva_eliminar", [$id]);
    }

    // El cliente puede cambiar reservas activas que no han empezado
    public static function sePuedeCancelar(array $r): bool
    {
        return in_array($r["estado"], ["pendiente", "confirmada"], true) && $r["fecha_inicio"] >= date("Y-m-d");
    }

    public static function sePuedeModificar(array $r): bool
    {
        return self::sePuedeCancelar($r) && $r["estado_pago"] !== "pagado";
    }

    public static function sePuedePagar(array $r): bool
    {
        return in_array($r["estado"], ["pendiente", "confirmada"], true) && $r["estado_pago"] !== "pagado";
    }

    // Lee los datos del formulario de reserva
    public static function leerFormulario(): array
    {
        return [
            "id_vehiculo" => (int) texto($_POST, "id_vehiculo"),
            "id_seguro" => (int) texto($_POST, "id_seguro"),
            "id_sede_retiro" => (int) texto($_POST, "id_sede_retiro"),
            "id_sede_devolucion" => (int) texto($_POST, "id_sede_devolucion"),
            "fecha_inicio" => texto($_POST, "fecha_inicio"),
            "fecha_fin" => texto($_POST, "fecha_fin"),
            "hora_retiro" => substr(texto($_POST, "hora_retiro"), 0, 5),
        ];
    }

    // Revisa las fechas. $original permite conservar la fecha de una reserva que ya empezo
    public static function validarFechas(string $inicio, string $fin, string $original = ""): string
    {
        if (!fechaValida($inicio) || !fechaValida($fin)) {
            return "Seleccione las fechas de retiro y devolución.";
        }
        if ($inicio < date("Y-m-d") && $inicio !== $original) {
            return "La fecha de retiro no puede ser anterior a hoy.";
        }
        if ($fin <= $inicio) {
            return "La fecha de devolución debe ser posterior a la de retiro.";
        }
        if ($inicio > date("Y-m-d", strtotime("+1 year")) || (strtotime($fin) - strtotime($inicio)) / 86400 > 90) {
            return "Se puede reservar hasta con un año de anticipación y por un máximo de 90 días.";
        }
        return "";
    }

    // Revisa todo el formulario. Devuelve el error o un texto vacio
    public static function validar(array $d, string $original = ""): string
    {
        if ($d["id_vehiculo"] < 1) {
            return "Seleccione un vehículo.";
        }
        $sedes = array_column(self::sedes(), "id_sede");
        $seguros = array_column(self::seguros(), "id_seguro");
        if (!in_array($d["id_sede_retiro"], $sedes) || !in_array($d["id_sede_devolucion"], $sedes) || !in_array($d["id_seguro"], $seguros)) {
            return "Revise los lugares y el seguro.";
        }
        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $d["hora_retiro"])) {
            return "La hora de retiro no es válida.";
        }
        return self::validarFechas($d["fecha_inicio"], $d["fecha_fin"], $original);
    }

    // Texto para cada codigo de error que devuelven los procedimientos
    public static function textoError(int $codigo): string
    {
        $textos = [
            0 => "El vehículo ya está reservado en esas fechas. Pruebe con otras fechas u otro vehículo.",
            -1 => "El vehículo seleccionado no está disponible.",
            -2 => "La reserva ya no se puede modificar porque está pagada, cancelada o finalizada.",
        ];
        return $textos[$codigo] ?? "No se pudo guardar la reserva.";
    }

    private static function valores(array $d): array
    {
        return [
            $d["id_vehiculo"], $d["id_seguro"], $d["id_sede_retiro"], $d["id_sede_devolucion"],
            $d["fecha_inicio"], $d["fecha_fin"], $d["hora_retiro"],
        ];
    }
}
