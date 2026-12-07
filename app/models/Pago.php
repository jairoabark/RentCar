<?php
class Pago
{
    const ESTADOS = ["pendiente", "pagado", "reembolsado", "anulado"];
    const METODOS = ["efectivo" => "Efectivo", "tarjeta" => "Tarjeta", "transferencia" => "Transferencia"];

    // Estados a los que puede pasar un pago
    const CAMBIOS = [
        "pendiente" => ["pagado", "anulado"],
        "pagado" => ["reembolsado"],
        "reembolsado" => [],
        "anulado" => [],
    ];

    // Devuelve 0 si la reserva ya esta pagada o no esta activa
    public static function registrar(int $idReserva, string $metodo, string $lugar, string $estado, ?string $referencia = null): int
    {
        return Conexion::resultado("sp_pago_registrar", [$idReserva, $metodo, $lugar, $referencia, $estado]);
    }

    public static function listar(string $estado = ""): array
    {
        return Conexion::listar("sp_pago_listar", [0, $estado]);
    }

    public static function porId(int $id): ?array
    {
        return $id > 0 ? Conexion::fila("sp_pago_listar", [$id, ""]) : null;
    }

    public static function cambiarEstado(int $id, string $estado): int
    {
        return Conexion::resultado("sp_pago_estado", [$id, $estado]);
    }

    public static function eliminar(int $id): int
    {
        return Conexion::resultado("sp_pago_eliminar", [$id]);
    }

    // Revisa los datos de la tarjeta. Nunca se guardan en la base
    public static function validarTarjeta(string $titular, string $numero, string $vence, string $cvv): string
    {
        if ($titular === "") {
            return "Escriba el nombre del titular.";
        }
        if (!preg_match('/^\d{16}$/', $numero) || !self::luhn($numero)) {
            return "El número de tarjeta no es válido.";
        }
        if (!preg_match('/^(0[1-9]|1[0-2])\/(\d{2})$/', $vence, $partes) || "20$partes[2]-$partes[1]" < date("Y-m")) {
            return "La tarjeta está vencida o la fecha no es válida.";
        }
        return preg_match('/^\d{3}$/', $cvv) ? "" : "El código de seguridad debe tener 3 dígitos.";
    }

    // Algoritmo de Luhn para detectar numeros de tarjeta mal escritos
    private static function luhn(string $numero): bool
    {
        $suma = 0;
        foreach (array_reverse(str_split($numero)) as $i => $digito) {
            $valor = $i % 2 === 1 ? $digito * 2 : (int) $digito;
            $suma += $valor > 9 ? $valor - 9 : $valor;
        }
        return $suma % 10 === 0;
    }
}
