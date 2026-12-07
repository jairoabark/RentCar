# Ruta Tica Rent a Car

Aplicación web para consultar vehículos, reservarlos, pagarlos y administrar el alquiler. Proyecto final del curso SC-502 Ambiente Web Cliente Servidor.

Tecnologías: PHP 8.1 o superior, MySQL o MariaDB, JavaScript con jQuery, Bootstrap 5 y PHPMailer.

## Instalación con XAMPP

1. Copie el proyecto en `C:\xampp\htdocs\RentCar`.
2. Encienda Apache y MySQL.
3. En phpMyAdmin, abra **Importar** y elija `database/ruta_tica_rent_car.sql`. El archivo crea la base completa. **Si ya tenía una versión anterior, borra sus tablas y las vuelve a crear.**
4. Si su MySQL tiene contraseña, copie `config/config.ejemplo.php` como `config/config.local.php` y escríbala ahí. Ese archivo no se sube a GitHub.
5. Abra http://localhost/RentCar/

## Usuarios de prueba

Todos usan la contraseña `prueba123`.

| Rol | Correo |
|---|---|
| Administrador | administrador@rutatica.com |
| Empleado | empleado@rutatica.com |
| Cliente | cliente@rutatica.com |

## Correo electrónico

Sin configurar, cada correo se guarda como archivo HTML en `storage/correos`. Para enviarlos de verdad con Gmail:

1. Active la verificación en dos pasos y cree una contraseña de aplicación en la cuenta de Google.
2. Escriba el correo y esa contraseña en `config/config.local.php`.
3. Si el proyecto no está en `http://localhost/RentCar/`, cambie también `url_base`.

Las consultas de la página Contacto llegan a ese mismo correo. Para la demostración, regístrese con un correo suyo, porque los usuarios de prueba no tienen un buzón real.

## Estructura MVC

| Carpeta | Contenido |
|---|---|
| `index.php` | Recibe todas las solicitudes: `index.php?c=controlador&a=accion` |
| `app/controllers` | Reciben los formularios, revisan permisos y eligen la vista |
| `app/models` | Validan y llaman los procedimientos almacenados |
| `app/views` | Pantallas HTML |
| `app/core` | Conexión, correo, controlador base y funciones de apoyo |
| `public` | CSS, JavaScript, imágenes y librerías |
| `database` | Script de la base de datos |
| `config` | Configuración |

## Estándar de programación

- Nombres en español.
- Clases en `PascalCase` y un archivo por clase: `ReservaController.php`.
- Métodos y variables en `camelCase`: `cambiarEstado()`.
- Tablas y columnas en `snake_case`. Los procedimientos empiezan con `sp_` y sus parámetros con `p_`.
- Comentarios cortos antes de la clase o del método cuando el nombre no lo explica todo.
- CSS y JavaScript siempre en archivos externos dentro de `public`.
- Todo acceso a datos pasa por un procedimiento almacenado.
- Todo formulario POST lleva `campoCsrf()` y todo texto que se muestra pasa por `e()`.
