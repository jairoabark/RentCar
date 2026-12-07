<?php
// Mantenimiento de usuarios. Solo administradores, y nadie cambia su propia cuenta desde aqui.
// Asi siempre queda al menos un administrador activo
class AdminUsuarioController extends Controlador
{
    public function index(): void
    {
        $this->exigirRol("admin");
        $buscar = texto($_GET, "buscar");
        $rol = texto($_GET, "rol");
        $this->vista("admin/usuarios", [
            "titulo" => "Usuarios",
            "menu" => "adminUsuario",
            "buscar" => $buscar,
            "rol" => $rol,
            "usuarios" => Usuario::listar($buscar, $rol),
        ], "admin");
    }

    public function formulario(): void
    {
        $this->exigirRol("admin");
        $id = (int) texto($_GET, "id");
        $usuario = $id > 0 ? $this->buscarOtro($id) : ["rol" => "cliente"];
        $usuario = array_merge($usuario, $_SESSION["formulario"] ?? []);
        unset($_SESSION["formulario"]);
        $this->vista("admin/usuario_formulario", [
            "titulo" => $id > 0 ? "Modificar usuario" : "Registrar usuario",
            "menu" => "adminUsuario",
            "id" => $id,
            "u" => $usuario,
        ], "admin");
    }

    public function guardar(): void
    {
        $this->exigirRol("admin");
        $this->exigirPost();
        $id = (int) texto($_POST, "id");
        if ($id > 0) {
            $this->buscarOtro($id);
        }
        $datos = [
            "nombre" => texto($_POST, "nombre"),
            "apellidos" => texto($_POST, "apellidos"),
            "correo" => texto($_POST, "correo"),
            "telefono" => texto($_POST, "telefono"),
            "rol" => texto($_POST, "rol"),
        ];
        $contrasena = $_POST["contrasena"] ?? "";

        $error = Usuario::validar($datos);
        if ($error === "" && !isset(Usuario::ROLES[$datos["rol"]])) {
            $error = "El rol no es válido.";
        }
        if ($error === "" && $id === 0) {
            $error = Usuario::validarContrasena($contrasena, $_POST["confirmar"] ?? "");
        }
        if ($error === "") {
            $guardado = $id > 0 ? Usuario::actualizar($id, $datos) : Usuario::crear($datos, $contrasena);
            $error = $guardado > 0 ? "" : "Ya existe una cuenta con ese correo.";
        }
        if ($error !== "") {
            $_SESSION["formulario"] = $datos;
            $this->error($error, "adminUsuario", "formulario", $id > 0 ? ["id" => $id] : []);
        }
        $this->mensaje("success", "El usuario se guardó correctamente.");
        $this->ir("adminUsuario");
    }

    // Activa o desactiva una cuenta
    public function estado(): void
    {
        $this->exigirRol("admin");
        $this->exigirPost();
        $usuario = $this->buscarOtro((int) texto($_POST, "id"));
        $activo = texto($_POST, "activo") === "1" ? 1 : 0;
        Usuario::cambiarEstado($usuario["id_usuario"], $activo);
        $this->mensaje("success", $activo ? "Usuario activado." : "Usuario desactivado. Ya no puede iniciar sesión.");
        $this->ir("adminUsuario");
    }

    public function eliminar(): void
    {
        $this->exigirRol("admin");
        $this->exigirPost();
        $usuario = $this->buscarOtro((int) texto($_POST, "id"));
        if (Usuario::eliminar($usuario["id_usuario"]) === 1) {
            $this->mensaje("success", "Usuario eliminado.");
        } else {
            $this->mensaje("warning", "El usuario tiene reservas, por eso se desactivó en lugar de eliminarse.");
        }
        $this->ir("adminUsuario");
    }

    // Busca un usuario distinto al que inicio sesion
    private function buscarOtro(int $id): array
    {
        $usuario = Usuario::porId($id);
        if (!$usuario || $id === $_SESSION["id_usuario"]) {
            $this->error("El usuario no existe o es su propia cuenta.", "adminUsuario");
        }
        return $usuario;
    }
}
