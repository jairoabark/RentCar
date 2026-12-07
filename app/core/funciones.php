<?php
// Funciones de apoyo que usan los controladores y las vistas

// Escapa un texto para mostrarlo en HTML
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, "UTF-8");
}

// Lee un texto de $_GET o $_POST sin espacios a los lados
function texto(array $datos, string $campo, string $defecto = ""): string
{
    $valor = $datos[$campo] ?? $defecto;
    return is_string($valor) ? trim($valor) : $defecto;
}

// Arma la direccion de una accion
function url(string $c, string $a = "index", array $extra = []): string
{
    return "index.php?" . http_build_query(array_merge(["c" => $c, "a" => $a], $extra));
}

function dinero($monto): string
{
    return "₡" . number_format((float) $monto, 0, ",", " ");
}

function fecha($valor): string
{
    return date("d/m/Y", strtotime($valor));
}

// Marca la opcion elegida en un select
function elegido($a, $b): string
{
    return (string) $a === (string) $b ? "selected" : "";
}

// Campo oculto que protege los formularios contra CSRF
function campoCsrf(): string
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION["csrf"] . '">';
}

// Color de Bootstrap segun el estado de una reserva o un pago
function colorEstado(string $estado): string
{
    $colores = [
        "pendiente" => "text-bg-warning",
        "confirmada" => "text-bg-success",
        "pagado" => "text-bg-success",
        "cancelada" => "text-bg-danger",
        "anulado" => "text-bg-danger",
        "reembolsado" => "text-bg-info",
    ];
    return $colores[$estado] ?? "text-bg-secondary";
}

// Revisa que una fecha exista y venga como AAAA-MM-DD
function fechaValida(string $valor): bool
{
    $fecha = DateTime::createFromFormat("!Y-m-d", $valor);
    return $fecha && $fecha->format("Y-m-d") === $valor;
}

function telefonoValido(string $telefono): bool
{
    return preg_match('/^[2-8]\d{3}-\d{4}$/', $telefono) === 1;
}
