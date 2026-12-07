<?php
// Registro, inicio y cierre de sesion, perfil y contrasenas
class CuentaController extends Controlador
{
    // Mi cuenta
    public function index(): void
    {
        $this->exigirRol("cliente", "empleado", "admin");
        $this->vista("cuenta/perfil", [
            "titulo" => "Mi cuenta",
            "menu" => "cuenta",
            "usuario" => Usuario::porId($_SESSION["id_usuario"]),
        ]);
    }

    public function login(): void
    {
        $this->vista("cuenta/login", ["titulo" => "Iniciar sesión", "menu" => "login"]);
    }

    // Revisa las credenciales y abre la sesion
    public function entrar(): void
    {
        $this->exigirPost();
        $usuario = Usuario::porCorreo(texto($_POST, "correo"));
        $contrasena = is_string($_POST["contrasena"] ?? null) ? $_POST["contrasena"] : "";

        if (!$usuario || !$usuario["activo"] || !password_verify($contrasena, $usuario["contrasena"])) {
            $this->error("El correo o la contraseña no son correctos.", "cuenta", "login");
        }

        session_regenerate_id(true);
        $_SESSION["id_usuario"] = $usuario["id_usuario"];
        $_SESSION["nombre"] = $usuario["nombre"];
        $_SESSION["rol"] = $usuario["rol"];

        $destino = $_SESSION["destino"] ?? "";
        unset($_SESSION["destino"]);
        if ($destino !== "") {
            header("Location: $destino");
            exit;
        }
        $usuario["rol"] === "cliente" ? $this->ir("reserva") : $this->ir("panel");
    }

    public function salir(): void
    {
        $this->exigirPost();
        $_SESSION = [];
        session_regenerate_id(true);
        $this->mensaje("success", "Sesión cerrada correctamente.");
        $this->ir("cuenta", "login");
    }

    public function registro(): void
    {
        $datos = $_SESSION["formulario"] ?? [];
        unset($_SESSION["formulario"]);
        $this->vista("cuenta/registro", ["titulo" => "Crear cuenta", "menu" => "", "datos" => $datos]);
    }

    // Crea una cuenta con rol de cliente
    public function registrar(): void
    {
        $this->exigirPost();
        $datos = $this->leerDatos();
        $datos["rol"] = "cliente";
        $contrasena = $_POST["contrasena"] ?? "";

        $error = Usuario::validar($datos) ?: Usuario::validarContrasena($contrasena, $_POST["confirmar"] ?? "");
        if ($error === "" && Usuario::crear($datos, $contrasena) === 0) {
            $error = "Ya existe una cuenta con ese correo.";
        }
        if ($error !== "") {
            $_SESSION["formulario"] = $datos;
            $this->error($error, "cuenta", "registro");
        }

        Correo::enviar(
            $datos["correo"],
            "Bienvenido a Ruta Tica",
            "<p>Hola " . e($datos["nombre"]) . ",</p><p>Su cuenta fue creada. Ya puede iniciar sesión y reservar.</p>"
        );
        $this->mensaje("success", "Cuenta creada. Ya puede iniciar sesión.");
        $this->ir("cuenta", "login");
    }

    // Actualiza los datos personales
    public function guardar(): void
    {
        $this->exigirRol("cliente", "empleado", "admin");
        $this->exigirPost();
        $usuario = Usuario::porId($_SESSION["id_usuario"]);
        $datos = $this->leerDatos();
        $datos["correo"] = $usuario["correo"];
        $datos["rol"] = $usuario["rol"];

        $error = Usuario::validar($datos);
        if ($error !== "") {
            $this->error($error, "cuenta");
        }
        Usuario::actualizar($usuario["id_usuario"], $datos);
        $_SESSION["nombre"] = $datos["nombre"];
        $this->mensaje("success", "Sus datos se actualizaron.");
        $this->ir("cuenta");
    }

    // Cambia la contrasena con la sesion iniciada
    public function cambiarContrasena(): void
    {
        $this->exigirRol("cliente", "empleado", "admin");
        $this->exigirPost();
        $usuario = Usuario::porId($_SESSION["id_usuario"]);
        $nueva = $_POST["contrasena"] ?? "";

        if (!password_verify($_POST["actual"] ?? "", $usuario["contrasena"])) {
            $this->error("La contraseña actual no es correcta.", "cuenta");
        }
        $error = Usuario::validarContrasena($nueva, $_POST["confirmar"] ?? "");
        if ($error !== "") {
            $this->error($error, "cuenta");
        }
        Usuario::cambiarContrasena($usuario["id_usuario"], $nueva);
        $this->mensaje("success", "La contraseña se cambió correctamente.");
        $this->ir("cuenta");
    }

    public function recuperar(): void
    {
        $this->vista("cuenta/recuperar", ["titulo" => "Recuperar contraseña", "menu" => ""]);
    }

    // Envia el enlace de recuperacion. El mensaje es igual aunque el correo no exista
    public function enviarRecuperacion(): void
    {
        $this->exigirPost();
        $usuario = Usuario::porCorreo(texto($_POST, "correo"));
        if ($usuario && $usuario["activo"]) {
            Correo::recuperacion($usuario, Usuario::crearToken($usuario["id_usuario"]));
        }
        $this->mensaje("info", "Si el correo está registrado, recibirá un enlace para crear una contraseña nueva.");
        $this->ir("cuenta", "login");
    }

    public function restablecer(): void
    {
        $token = texto($_GET, "token");
        if (!Usuario::porToken($token)) {
            $this->error("El enlace no es válido o ya venció. Solicite uno nuevo.", "cuenta", "recuperar");
        }
        $this->vista("cuenta/restablecer", ["titulo" => "Nueva contraseña", "menu" => "", "token" => $token]);
    }

    // Guarda la contrasena nueva que llega desde el enlace del correo
    public function guardarContrasena(): void
    {
        $this->exigirPost();
        $token = texto($_POST, "token");
        $nueva = $_POST["contrasena"] ?? "";
        $usuario = Usuario::porToken($token);
        if (!$usuario) {
            $this->error("El enlace no es válido o ya venció. Solicite uno nuevo.", "cuenta", "recuperar");
        }
        $error = Usuario::validarContrasena($nueva, $_POST["confirmar"] ?? "");
        if ($error !== "") {
            $this->error($error, "cuenta", "restablecer", ["token" => $token]);
        }
        Usuario::cambiarContrasena($usuario["id_usuario"], $nueva);
        $this->mensaje("success", "Contraseña actualizada. Ya puede iniciar sesión.");
        $this->ir("cuenta", "login");
    }

    private function leerDatos(): array
    {
        return [
            "nombre" => texto($_POST, "nombre"),
            "apellidos" => texto($_POST, "apellidos"),
            "correo" => texto($_POST, "correo"),
            "telefono" => texto($_POST, "telefono"),
        ];
    }
}
