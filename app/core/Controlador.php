<?php
// Clase base de todos los controladores
class Controlador
{
    // Muestra una vista dentro de la plantilla
    protected function vista(string $vista, array $datos = [], string $plantilla = "publica"): void
    {
        extract($datos);
        $mensaje = $_SESSION["mensaje"] ?? null;
        unset($_SESSION["mensaje"]);
        require __DIR__ . "/../views/plantillas/{$plantilla}_inicio.php";
        require __DIR__ . "/../views/$vista.php";
        require __DIR__ . "/../views/plantillas/{$plantilla}_fin.php";
    }

    // Guarda un mensaje para mostrarlo en la siguiente pantalla
    protected function mensaje(string $tipo, string $texto): void
    {
        $_SESSION["mensaje"] = ["tipo" => $tipo, "texto" => $texto];
    }

    protected function ir(string $c, string $a = "index", array $extra = []): never
    {
        header("Location: " . url($c, $a, $extra));
        exit;
    }

    // Muestra un error y vuelve a la pantalla indicada
    protected function error(string $texto, string $c, string $a = "index", array $extra = []): never
    {
        $this->mensaje("danger", $texto);
        $this->ir($c, $a, $extra);
    }

    // Solo deja pasar a usuarios activos con alguno de los roles
    protected function exigirRol(string ...$roles): void
    {
        if (!isset($_SESSION["id_usuario"])) {
            if ($_SERVER["REQUEST_METHOD"] === "GET" && !isset($_SERVER["HTTP_X_REQUESTED_WITH"])) {
                $_SESSION["destino"] = "index.php?" . $_SERVER["QUERY_STRING"];
            }
            $this->error("Inicie sesión para continuar.", "cuenta", "login");
        }
        $usuario = Usuario::porId($_SESSION["id_usuario"]);
        if (!$usuario || !$usuario["activo"]) {
            unset($_SESSION["id_usuario"], $_SESSION["nombre"], $_SESSION["rol"]);
            $this->error("Su cuenta no está activa.", "cuenta", "login");
        }
        $_SESSION["rol"] = $usuario["rol"];
        if (!in_array($usuario["rol"], $roles, true)) {
            $this->error("No tiene permiso para entrar a esa página.", "inicio");
        }
    }

    // Revisa que el formulario venga por POST y con el token correcto
    protected function exigirPost(): void
    {
        $token = texto($_POST, "csrf");
        if ($_SERVER["REQUEST_METHOD"] !== "POST" || $token === "" || !hash_equals($_SESSION["csrf"] ?? "", $token)) {
            $this->error("El formulario venció. Inténtelo de nuevo.", "inicio");
        }
    }
}
