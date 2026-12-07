<?php
class Usuario
{
    const ROLES = ["cliente" => "Cliente", "empleado" => "Empleado", "admin" => "Administrador"];

    // Devuelve el id nuevo o 0 si el correo ya existe
    public static function crear(array $d, string $contrasena): int
    {
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        return Conexion::resultado("sp_usuario_crear", [$d["nombre"], $d["apellidos"], $d["correo"], $d["telefono"], $hash, $d["rol"]]);
    }

    public static function porId(int $id): ?array
    {
        return Conexion::fila("sp_usuario_por_id", [$id]);
    }

    public static function porCorreo(string $correo): ?array
    {
        return Conexion::fila("sp_usuario_por_correo", [$correo]);
    }

    public static function listar(string $buscar = "", string $rol = ""): array
    {
        return Conexion::listar("sp_usuario_listar", [$buscar, $rol]);
    }

    // Devuelve 0 si el correo pertenece a otra cuenta
    public static function actualizar(int $id, array $d): int
    {
        return Conexion::resultado("sp_usuario_actualizar", [$id, $d["nombre"], $d["apellidos"], $d["correo"], $d["telefono"], $d["rol"]]);
    }

    public static function cambiarContrasena(int $id, string $contrasena): void
    {
        Conexion::listar("sp_usuario_contrasena", [$id, password_hash($contrasena, PASSWORD_DEFAULT)]);
    }

    // Crea el token de recuperacion. En la base solo queda su hash
    public static function crearToken(int $id): string
    {
        $token = bin2hex(random_bytes(32));
        Conexion::listar("sp_usuario_token", [$id, hash("sha256", $token)]);
        return $token;
    }

    public static function porToken(string $token): ?array
    {
        return Conexion::fila("sp_usuario_por_token", [hash("sha256", $token)]);
    }

    public static function cambiarEstado(int $id, int $activo): void
    {
        Conexion::listar("sp_usuario_estado", [$id, $activo]);
    }

    // Devuelve 0 si tiene reservas y solo se desactivo
    public static function eliminar(int $id): int
    {
        return Conexion::resultado("sp_usuario_eliminar", [$id]);
    }

    // Revisa los datos personales. Devuelve el error o un texto vacio
    public static function validar(array $d): string
    {
        if ($d["nombre"] === "" || $d["apellidos"] === "" || mb_strlen($d["nombre"]) > 100 || mb_strlen($d["apellidos"]) > 100) {
            return "El nombre y los apellidos son obligatorios.";
        }
        if (!filter_var($d["correo"], FILTER_VALIDATE_EMAIL) || strlen($d["correo"]) > 150) {
            return "El correo electrónico no es válido.";
        }
        if ($d["telefono"] !== "" && !telefonoValido($d["telefono"])) {
            return "El teléfono debe tener el formato 8888-8888.";
        }
        return "";
    }

    // Revisa la contrasena nueva. Devuelve el error o un texto vacio
    public static function validarContrasena(string $contrasena, string $confirmar): string
    {
        if (strlen($contrasena) < 8 || strlen($contrasena) > 72 || !preg_match('/[A-Za-z]/', $contrasena) || !preg_match('/\d/', $contrasena)) {
            return "La contraseña debe tener entre 8 y 72 caracteres, con letras y números.";
        }
        return $contrasena === $confirmar ? "" : "Las contraseñas no coinciden.";
    }
}
