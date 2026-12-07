<?php
require_once __DIR__ . "/../../libs/PHPMailer/Exception.php";
require_once __DIR__ . "/../../libs/PHPMailer/PHPMailer.php";
require_once __DIR__ . "/../../libs/PHPMailer/SMTP.php";

use PHPMailer\PHPMailer\PHPMailer;

// Envio de notificaciones por correo electronico
class Correo
{
    // Envia el correo por SMTP. Sin SMTP configurado lo guarda en storage/correos
    public static function enviar(string $para, string $asunto, string $contenido): bool
    {
        $config = require __DIR__ . "/../../config/config.php";
        $html = '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"></head>'
            . '<body style="font-family:Arial,sans-serif;color:#172338">'
            . '<h2 style="background:#10233f;color:#ffd447;padding:16px">Ruta Tica Rent a Car</h2>'
            . $contenido . '<p>Gracias por elegir Ruta Tica.</p></body></html>';

        if ($config["smtp_usuario"] === "") {
            $archivo = date("Ymd-His") . "-" . bin2hex(random_bytes(4)) . ".html";
            $encabezado = "<p>Para: " . e($para) . "<br>Asunto: " . e($asunto) . "</p>";
            @file_put_contents(__DIR__ . "/../../storage/correos/$archivo", str_replace("</head>", "</head>$encabezado", $html));
            return false;
        }

        try {
            $correo = new PHPMailer(true);
            $correo->isSMTP();
            $correo->Host = $config["smtp_host"];
            $correo->Port = $config["smtp_puerto"];
            $correo->SMTPAuth = true;
            $correo->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $correo->Username = $config["smtp_usuario"];
            // Google muestra la contrasena de aplicacion con espacios
            $correo->Password = preg_replace('/\s+/u', "", $config["smtp_contrasena"]);
            $correo->Timeout = 15;
            $correo->CharSet = "UTF-8";
            $correo->setFrom($config["smtp_usuario"], "Ruta Tica Rent a Car");
            $correo->addAddress($para);
            $correo->isHTML(true);
            $correo->Subject = $asunto;
            $correo->Body = $html;
            return $correo->send();
        } catch (Exception $error) {
            error_log("Correo no enviado: " . $error->getMessage());
            return false;
        }
    }

    // Avisa al cliente sobre un cambio en su reserva
    public static function reserva(array $reserva, string $asunto, string $texto): bool
    {
        $contenido = "<p>Hola " . e($reserva["nombre"]) . ",</p><p>" . e($texto) . "</p><ul>"
            . "<li>Código: RT-" . $reserva["id_reserva"] . "</li>"
            . "<li>Vehículo: " . e($reserva["vehiculo"]) . "</li>"
            . "<li>Retiro: " . fecha($reserva["fecha_inicio"]) . " en " . e($reserva["sede_retiro"]) . "</li>"
            . "<li>Devolución: " . fecha($reserva["fecha_fin"]) . " en " . e($reserva["sede_devolucion"]) . "</li>"
            . "<li>Total: " . dinero($reserva["precio_total"]) . "</li>"
            . "<li>Estado: " . e($reserva["estado"]) . "</li></ul>";
        return self::enviar($reserva["correo"], $asunto . " RT-" . $reserva["id_reserva"], $contenido);
    }

    // Envia una consulta a la empresa. Sin SMTP la consulta queda en storage/correos
    public static function contacto(array $d): bool
    {
        $config = require __DIR__ . "/../../config/config.php";
        $contenido = "<p>Nombre: " . e($d["nombre"]) . "<br>Correo: " . e($d["correo"]) . "</p>"
            . "<p>" . nl2br(e($d["consulta"])) . "</p>";
        $para = $config["smtp_usuario"] ?: "contacto@rutatica.com";
        return self::enviar($para, "Consulta de un cliente", $contenido) || $config["smtp_usuario"] === "";
    }

    // Envia el enlace para crear una contrasena nueva
    public static function recuperacion(array $usuario, string $token): bool
    {
        $config = require __DIR__ . "/../../config/config.php";
        $enlace = $config["url_base"] . url("cuenta", "restablecer", ["token" => $token]);
        $contenido = "<p>Hola " . e($usuario["nombre"]) . ",</p>"
            . "<p>Para crear una contraseña nueva, abra este enlace. Vence en una hora.</p>"
            . '<p><a href="' . e($enlace) . '">Restablecer contraseña</a></p>'
            . "<p>Si usted no lo pidió, ignore este correo.</p>";
        return self::enviar($usuario["correo"], "Recuperar contraseña", $contenido);
    }
}
