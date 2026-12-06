<?php
require_once "auth.php";
csrf_validar();

$id = (int) ($_POST["id"] ?? 0);
$accion = $_POST["accion"] ?? "";

if ($id === (int) $_SESSION["id_usuario"]) {
    flash("error", "No puede modificar ni eliminar su propia cuenta desde aquí.");
    redirigir("usuarios.php");
}

$stmt = $conexion->prepare("SELECT id_usuario, rol, activo FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$u) {
    flash("error", "El usuario no existe.");
    redirigir("usuarios.php");
}

// Cantidad de administradores activos: nunca se puede dejar el sistema sin ninguno
function admins_activos(mysqli $c): int
{
    return (int) $c->query("SELECT COUNT(*) AS t FROM usuarios WHERE rol='admin' AND activo=1")->fetch_assoc()["t"];
}
$es_admin_activo = $u["rol"] === "admin" && (int) $u["activo"] === 1;

if ($accion === "rol") {
    $rol = $_POST["rol"] ?? "";
    if (!in_array($rol, ["admin", "cliente"], true)) {
        flash("error", "Rol no válido.");
    } elseif ($es_admin_activo && $rol !== "admin" && admins_activos($conexion) <= 1) {
        flash("error", "Debe existir al menos un administrador activo.");
    } else {
        $stmt = $conexion->prepare("UPDATE usuarios SET rol = ? WHERE id_usuario = ?");
        $stmt->bind_param("si", $rol, $id);
        $stmt->execute();
        flash("exito", "Rol actualizado.");
    }
    redirigir("usuarios.php");
}

if ($accion === "alternar") {
    if ($es_admin_activo && admins_activos($conexion) <= 1) {
        flash("error", "Debe existir al menos un administrador activo.");
        redirigir("usuarios.php");
    }
    $nuevo = $u["activo"] ? 0 : 1;
    $stmt = $conexion->prepare("UPDATE usuarios SET activo = ? WHERE id_usuario = ?");
    $stmt->bind_param("ii", $nuevo, $id);
    $stmt->execute();
    flash("exito", $nuevo ? "Usuario activado." : "Usuario desactivado: ya no puede iniciar sesión.");
    redirigir("usuarios.php");
}

if ($accion === "eliminar") {
    if ($es_admin_activo && admins_activos($conexion) <= 1) {
        flash("error", "Debe existir al menos un administrador activo.");
        redirigir("usuarios.php");
    }
    $stmt = $conexion->prepare("SELECT COUNT(*) AS t FROM reservas WHERE id_usuario = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $total = (int) $stmt->get_result()->fetch_assoc()["t"];
    $stmt->close();

    if ($total > 0) {
        // Tiene historial de reservas (FK): se desactiva en vez de borrar
        $stmt = $conexion->prepare("UPDATE usuarios SET activo = 0 WHERE id_usuario = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        flash("error", "No se puede eliminar: tiene $total reserva(s). Se desactivó en su lugar.");
        redirigir("usuarios.php");
    }
    $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    flash("exito", "Usuario eliminado.");
    redirigir("usuarios.php");
}

flash("error", "Acción no válida.");
redirigir("usuarios.php");
