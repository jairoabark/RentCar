-- ==========================================================
-- Ruta Tica Rent a Car - Base de datos completa
-- Tablas, procedimientos almacenados y datos iniciales
-- ATENCION: vuelve a crear las tablas desde cero
-- ==========================================================

CREATE DATABASE IF NOT EXISTS ruta_tica_rent_car;
ALTER DATABASE ruta_tica_rent_car CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE ruta_tica_rent_car;
SET NAMES utf8mb4 COLLATE utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS pagos;
DROP TABLE IF EXISTS reservas;
DROP TABLE IF EXISTS seguros;
DROP TABLE IF EXISTS sedes;
DROP TABLE IF EXISTS vehiculos;
DROP TABLE IF EXISTS usuarios;
SET FOREIGN_KEY_CHECKS = 1;

-- ==========================================================
-- TABLAS
-- ==========================================================

CREATE TABLE usuarios (
  id_usuario INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  apellidos VARCHAR(100) NOT NULL,
  correo VARCHAR(150) NOT NULL,
  telefono VARCHAR(20) DEFAULT NULL,
  contrasena VARCHAR(255) NOT NULL,
  rol ENUM('admin','empleado','cliente') NOT NULL DEFAULT 'cliente',
  activo TINYINT NOT NULL DEFAULT 1,
  token_recuperacion CHAR(64) DEFAULT NULL,
  token_expira DATETIME DEFAULT NULL,
  fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_usuario),
  UNIQUE KEY uk_usuarios_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE vehiculos (
  id_vehiculo INT NOT NULL AUTO_INCREMENT,
  marca VARCHAR(50) NOT NULL,
  modelo VARCHAR(50) NOT NULL,
  anio SMALLINT NOT NULL,
  categoria ENUM('Economico','Sedan','SUV','Pickup','Microbus') NOT NULL,
  transmision ENUM('Manual','Automatica') NOT NULL,
  capacidad TINYINT NOT NULL DEFAULT 5,
  combustible ENUM('Gasolina','Diesel','Hibrido','Electrico') NOT NULL DEFAULT 'Gasolina',
  precio_dia DECIMAL(10,2) NOT NULL,
  imagen_url VARCHAR(500) DEFAULT NULL,
  activo TINYINT NOT NULL DEFAULT 1,
  fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_vehiculo),
  KEY idx_vehiculos_filtros (activo, categoria, transmision, precio_dia)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE sedes (
  id_sede INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  PRIMARY KEY (id_sede)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE seguros (
  id_seguro INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(50) NOT NULL,
  descripcion VARCHAR(150) NOT NULL,
  precio_dia DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id_seguro)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE reservas (
  id_reserva INT NOT NULL AUTO_INCREMENT,
  id_usuario INT NOT NULL,
  id_vehiculo INT NOT NULL,
  id_seguro INT NOT NULL,
  id_sede_retiro INT NOT NULL,
  id_sede_devolucion INT NOT NULL,
  fecha_inicio DATE NOT NULL,
  fecha_fin DATE NOT NULL,
  hora_retiro TIME NOT NULL,
  estado ENUM('pendiente','confirmada','cancelada','finalizada') NOT NULL DEFAULT 'pendiente',
  subtotal DECIMAL(12,2) NOT NULL,
  impuesto DECIMAL(12,2) NOT NULL,
  precio_total DECIMAL(12,2) NOT NULL,
  motivo_cancelacion VARCHAR(600) DEFAULT NULL,
  fecha_reserva TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_reserva),
  KEY idx_reservas_fechas (id_vehiculo, estado, fecha_inicio, fecha_fin),
  CONSTRAINT fk_reservas_usuarios FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario),
  CONSTRAINT fk_reservas_vehiculos FOREIGN KEY (id_vehiculo) REFERENCES vehiculos (id_vehiculo),
  CONSTRAINT fk_reservas_seguros FOREIGN KEY (id_seguro) REFERENCES seguros (id_seguro),
  CONSTRAINT fk_reservas_sede_retiro FOREIGN KEY (id_sede_retiro) REFERENCES sedes (id_sede),
  CONSTRAINT fk_reservas_sede_devolucion FOREIGN KEY (id_sede_devolucion) REFERENCES sedes (id_sede)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE pagos (
  id_pago INT NOT NULL AUTO_INCREMENT,
  id_reserva INT NOT NULL,
  monto DECIMAL(12,2) NOT NULL,
  metodo_pago ENUM('efectivo','tarjeta','transferencia') NOT NULL,
  lugar ENUM('linea','sucursal') NOT NULL DEFAULT 'sucursal',
  referencia VARCHAR(30) DEFAULT NULL,
  estado ENUM('pendiente','pagado','reembolsado','anulado') NOT NULL DEFAULT 'pendiente',
  fecha_pago TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_pago),
  CONSTRAINT fk_pagos_reservas FOREIGN KEY (id_reserva) REFERENCES reservas (id_reserva)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ==========================================================
-- DATOS INICIALES
-- Los tres usuarios de prueba usan la contrasena: prueba123
-- ==========================================================

INSERT INTO usuarios (nombre, apellidos, correo, telefono, contrasena, rol) VALUES
('Henry', 'Gomez', 'administrador@rutatica.com', '8888-8888', '$2y$10$yfwRN4nMSE1Pa1vtNzDQaOkB2OFql4YpBX5Ok4SjKo5ZHHcwkPWju', 'admin'),
('Elena', 'Mora', 'empleado@rutatica.com', '8777-7777', '$2y$10$yfwRN4nMSE1Pa1vtNzDQaOkB2OFql4YpBX5Ok4SjKo5ZHHcwkPWju', 'empleado'),
('Carlos', 'Vargas', 'cliente@rutatica.com', '8666-6666', '$2y$10$yfwRN4nMSE1Pa1vtNzDQaOkB2OFql4YpBX5Ok4SjKo5ZHHcwkPWju', 'cliente');

INSERT INTO sedes (nombre) VALUES
('Aeropuerto Juan Santamaría'), ('San José Centro'), ('Aeropuerto de Liberia');

INSERT INTO seguros (nombre, descripcion, precio_dia) VALUES
('Básico', 'Cubre daños a terceros.', 6000),
('Completo', 'Cubre daños a terceros, al vehículo y robo.', 12000);

INSERT INTO vehiculos (marca, modelo, anio, categoria, transmision, capacidad, combustible, precio_dia, imagen_url) VALUES
('Toyota','Yaris',2023,'Economico','Automatica',5,'Gasolina',22000,'https://commons.wikimedia.org/wiki/Special:FilePath/Toyota_Yaris_Sport_1.5E_2023.jpg?width=800'),
('Toyota','RAV4',2024,'SUV','Automatica',5,'Gasolina',42000,'https://commons.wikimedia.org/wiki/Special:FilePath/Toyota_RAV4_4x4_LTD_Hybrid_2024.jpg?width=800'),
('Hyundai','Accent',2022,'Sedan','Manual',5,'Gasolina',20000,'https://commons.wikimedia.org/wiki/Special:FilePath/2022_Hyundai_Accent%2C_rear_2.5.23.jpg?width=800'),
('Mitsubishi','L200',2023,'Pickup','Manual',5,'Diesel',48000,'https://commons.wikimedia.org/wiki/Special:FilePath/Mitsubishi_L200_Katana_CRT_2023_%2854522603668%29.jpg?width=800'),
('Suzuki','Vitara',2024,'SUV','Automatica',5,'Gasolina',38000,'https://commons.wikimedia.org/wiki/Special:FilePath/2024_Suzuki_Vitara_%284th_generation%29_DSC_7925.jpg?width=800'),
('Nissan','Versa',2023,'Sedan','Automatica',5,'Gasolina',26000,'https://commons.wikimedia.org/wiki/Special:FilePath/2023_Nissan_Versa_%28N18%29_IMG_3099.jpg?width=800');

-- ==========================================================
-- PROCEDIMIENTOS ALMACENADOS
-- ==========================================================
DELIMITER $$

-- ---------------------- USUARIOS ----------------------

-- Registra un usuario. Devuelve 0 si el correo ya existe
DROP PROCEDURE IF EXISTS sp_usuario_crear$$
CREATE PROCEDURE sp_usuario_crear(IN p_nombre VARCHAR(100), IN p_apellidos VARCHAR(100), IN p_correo VARCHAR(150),
  IN p_telefono VARCHAR(20), IN p_contrasena VARCHAR(255), IN p_rol VARCHAR(20))
BEGIN
  IF EXISTS (SELECT 1 FROM usuarios WHERE correo = p_correo) THEN
    SELECT 0 AS resultado;
  ELSE
    INSERT INTO usuarios (nombre, apellidos, correo, telefono, contrasena, rol)
    VALUES (p_nombre, p_apellidos, p_correo, p_telefono, p_contrasena, p_rol);
    SELECT LAST_INSERT_ID() AS resultado;
  END IF;
END$$

DROP PROCEDURE IF EXISTS sp_usuario_por_correo$$
CREATE PROCEDURE sp_usuario_por_correo(IN p_correo VARCHAR(150))
BEGIN
  SELECT * FROM usuarios WHERE correo = p_correo;
END$$

DROP PROCEDURE IF EXISTS sp_usuario_por_id$$
CREATE PROCEDURE sp_usuario_por_id(IN p_id INT)
BEGIN
  SELECT * FROM usuarios WHERE id_usuario = p_id;
END$$

-- Lista usuarios. Los filtros vacios no se aplican
DROP PROCEDURE IF EXISTS sp_usuario_listar$$
CREATE PROCEDURE sp_usuario_listar(IN p_buscar VARCHAR(100), IN p_rol VARCHAR(20))
BEGIN
  SELECT id_usuario, nombre, apellidos, correo, telefono, rol, activo, fecha_registro
  FROM usuarios
  WHERE (p_buscar = '' OR CONCAT(nombre, ' ', apellidos, ' ', correo) LIKE CONCAT('%', p_buscar, '%'))
    AND (p_rol = '' OR rol = p_rol)
  ORDER BY id_usuario DESC;
END$$

-- Actualiza los datos de un usuario. Devuelve 0 si el correo es de otra cuenta
DROP PROCEDURE IF EXISTS sp_usuario_actualizar$$
CREATE PROCEDURE sp_usuario_actualizar(IN p_id INT, IN p_nombre VARCHAR(100), IN p_apellidos VARCHAR(100),
  IN p_correo VARCHAR(150), IN p_telefono VARCHAR(20), IN p_rol VARCHAR(20))
BEGIN
  IF EXISTS (SELECT 1 FROM usuarios WHERE correo = p_correo AND id_usuario <> p_id) THEN
    SELECT 0 AS resultado;
  ELSE
    UPDATE usuarios SET nombre = p_nombre, apellidos = p_apellidos, correo = p_correo,
      telefono = p_telefono, rol = p_rol
    WHERE id_usuario = p_id;
    SELECT 1 AS resultado;
  END IF;
END$$

-- Cambia la contrasena y borra el token de recuperacion
DROP PROCEDURE IF EXISTS sp_usuario_contrasena$$
CREATE PROCEDURE sp_usuario_contrasena(IN p_id INT, IN p_contrasena VARCHAR(255))
BEGIN
  UPDATE usuarios SET contrasena = p_contrasena, token_recuperacion = NULL, token_expira = NULL
  WHERE id_usuario = p_id;
END$$

-- Guarda el token de recuperacion, valido por una hora
DROP PROCEDURE IF EXISTS sp_usuario_token$$
CREATE PROCEDURE sp_usuario_token(IN p_id INT, IN p_token CHAR(64))
BEGIN
  UPDATE usuarios SET token_recuperacion = p_token, token_expira = DATE_ADD(NOW(), INTERVAL 1 HOUR)
  WHERE id_usuario = p_id;
END$$

DROP PROCEDURE IF EXISTS sp_usuario_por_token$$
CREATE PROCEDURE sp_usuario_por_token(IN p_token CHAR(64))
BEGIN
  SELECT * FROM usuarios WHERE token_recuperacion = p_token AND token_expira > NOW() AND activo = 1;
END$$

DROP PROCEDURE IF EXISTS sp_usuario_estado$$
CREATE PROCEDURE sp_usuario_estado(IN p_id INT, IN p_activo TINYINT)
BEGIN
  UPDATE usuarios SET activo = p_activo WHERE id_usuario = p_id;
END$$

-- Elimina un usuario. Si tiene reservas devuelve 0 y solo lo desactiva
DROP PROCEDURE IF EXISTS sp_usuario_eliminar$$
CREATE PROCEDURE sp_usuario_eliminar(IN p_id INT)
BEGIN
  IF EXISTS (SELECT 1 FROM reservas WHERE id_usuario = p_id) THEN
    UPDATE usuarios SET activo = 0 WHERE id_usuario = p_id;
    SELECT 0 AS resultado;
  ELSE
    DELETE FROM usuarios WHERE id_usuario = p_id;
    SELECT 1 AS resultado;
  END IF;
END$$

-- ---------------------- VEHICULOS ----------------------

-- Catalogo publico. Con fechas, oculta los vehiculos ocupados
DROP PROCEDURE IF EXISTS sp_vehiculo_catalogo$$
CREATE PROCEDURE sp_vehiculo_catalogo(IN p_categoria VARCHAR(20), IN p_transmision VARCHAR(20), IN p_capacidad INT,
  IN p_minimo DECIMAL(10,2), IN p_maximo DECIMAL(10,2), IN p_inicio DATE, IN p_fin DATE)
BEGIN
  SELECT v.*
  FROM vehiculos v
  WHERE v.activo = 1
    AND (p_categoria = '' OR v.categoria = p_categoria)
    AND (p_transmision = '' OR v.transmision = p_transmision)
    AND v.capacidad >= p_capacidad
    AND (p_minimo IS NULL OR v.precio_dia >= p_minimo)
    AND (p_maximo IS NULL OR v.precio_dia <= p_maximo)
    AND (p_inicio IS NULL OR p_fin IS NULL OR NOT EXISTS (
      SELECT 1 FROM reservas r
      WHERE r.id_vehiculo = v.id_vehiculo AND r.estado IN ('pendiente', 'confirmada')
        AND r.fecha_inicio <= p_fin AND r.fecha_fin >= p_inicio))
  ORDER BY v.precio_dia;
END$$

DROP PROCEDURE IF EXISTS sp_vehiculo_listar$$
CREATE PROCEDURE sp_vehiculo_listar(IN p_buscar VARCHAR(100), IN p_categoria VARCHAR(20), IN p_estado VARCHAR(1))
BEGIN
  SELECT * FROM vehiculos
  WHERE (p_buscar = '' OR CONCAT(marca, ' ', modelo) LIKE CONCAT('%', p_buscar, '%'))
    AND (p_categoria = '' OR categoria = p_categoria)
    AND (p_estado = '' OR activo = p_estado)
  ORDER BY id_vehiculo DESC;
END$$

DROP PROCEDURE IF EXISTS sp_vehiculo_por_id$$
CREATE PROCEDURE sp_vehiculo_por_id(IN p_id INT)
BEGIN
  SELECT * FROM vehiculos WHERE id_vehiculo = p_id;
END$$

-- Crea el vehiculo si el id es 0, si no lo actualiza
DROP PROCEDURE IF EXISTS sp_vehiculo_guardar$$
CREATE PROCEDURE sp_vehiculo_guardar(IN p_id INT, IN p_marca VARCHAR(50), IN p_modelo VARCHAR(50), IN p_anio INT,
  IN p_categoria VARCHAR(20), IN p_transmision VARCHAR(20), IN p_capacidad INT, IN p_combustible VARCHAR(20),
  IN p_precio DECIMAL(10,2), IN p_imagen VARCHAR(500), IN p_activo TINYINT)
BEGIN
  IF p_id = 0 THEN
    INSERT INTO vehiculos (marca, modelo, anio, categoria, transmision, capacidad, combustible, precio_dia, imagen_url, activo)
    VALUES (p_marca, p_modelo, p_anio, p_categoria, p_transmision, p_capacidad, p_combustible, p_precio, p_imagen, p_activo);
  ELSE
    UPDATE vehiculos SET marca = p_marca, modelo = p_modelo, anio = p_anio, categoria = p_categoria,
      transmision = p_transmision, capacidad = p_capacidad, combustible = p_combustible,
      precio_dia = p_precio, imagen_url = p_imagen, activo = p_activo
    WHERE id_vehiculo = p_id;
  END IF;
END$$

DROP PROCEDURE IF EXISTS sp_vehiculo_estado$$
CREATE PROCEDURE sp_vehiculo_estado(IN p_id INT, IN p_activo TINYINT)
BEGIN
  UPDATE vehiculos SET activo = p_activo WHERE id_vehiculo = p_id;
END$$

-- Elimina un vehiculo. Si tiene reservas devuelve 0 y solo lo desactiva
DROP PROCEDURE IF EXISTS sp_vehiculo_eliminar$$
CREATE PROCEDURE sp_vehiculo_eliminar(IN p_id INT)
BEGIN
  IF EXISTS (SELECT 1 FROM reservas WHERE id_vehiculo = p_id) THEN
    UPDATE vehiculos SET activo = 0 WHERE id_vehiculo = p_id;
    SELECT 0 AS resultado;
  ELSE
    DELETE FROM vehiculos WHERE id_vehiculo = p_id;
    SELECT 1 AS resultado;
  END IF;
END$$

-- Cuenta las reservas activas que chocan con las fechas
DROP PROCEDURE IF EXISTS sp_vehiculo_ocupado$$
CREATE PROCEDURE sp_vehiculo_ocupado(IN p_id INT, IN p_inicio DATE, IN p_fin DATE, IN p_excluir INT)
BEGIN
  SELECT COUNT(*) AS resultado FROM reservas
  WHERE id_vehiculo = p_id AND id_reserva <> p_excluir AND estado IN ('pendiente', 'confirmada')
    AND fecha_inicio <= p_fin AND fecha_fin >= p_inicio;
END$$

-- ---------------------- RESERVAS ----------------------

DROP PROCEDURE IF EXISTS sp_sede_listar$$
CREATE PROCEDURE sp_sede_listar()
BEGIN
  SELECT * FROM sedes ORDER BY id_sede;
END$$

DROP PROCEDURE IF EXISTS sp_seguro_listar$$
CREATE PROCEDURE sp_seguro_listar()
BEGIN
  SELECT * FROM seguros ORDER BY precio_dia;
END$$

-- Crea una reserva y calcula el total con seguro e IVA del 13%
-- Devuelve el id nuevo, 0 si esta ocupado o -1 si el vehiculo no existe
DROP PROCEDURE IF EXISTS sp_reserva_crear$$
CREATE PROCEDURE sp_reserva_crear(IN p_usuario INT, IN p_vehiculo INT, IN p_seguro INT, IN p_retiro INT,
  IN p_devolucion INT, IN p_inicio DATE, IN p_fin DATE, IN p_hora TIME)
BEGIN
  DECLARE v_precio DECIMAL(10,2) DEFAULT NULL;
  DECLARE v_seguro DECIMAL(10,2) DEFAULT 0;
  DECLARE v_ocupado INT DEFAULT 0;
  DECLARE v_subtotal DECIMAL(12,2);
  DECLARE v_impuesto DECIMAL(12,2);
  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    RESIGNAL;
  END;

  START TRANSACTION;
  -- Se bloquea el vehiculo para que no entren dos reservas a la vez
  SELECT precio_dia INTO v_precio FROM vehiculos WHERE id_vehiculo = p_vehiculo AND activo = 1 FOR UPDATE;

  IF v_precio IS NULL THEN
    ROLLBACK;
    SELECT -1 AS resultado;
  ELSE
    SELECT COUNT(*) INTO v_ocupado FROM reservas
    WHERE id_vehiculo = p_vehiculo AND estado IN ('pendiente', 'confirmada')
      AND fecha_inicio <= p_fin AND fecha_fin >= p_inicio;

    IF v_ocupado > 0 THEN
      ROLLBACK;
      SELECT 0 AS resultado;
    ELSE
      SELECT precio_dia INTO v_seguro FROM seguros WHERE id_seguro = p_seguro;
      SET v_subtotal = (v_precio + v_seguro) * DATEDIFF(p_fin, p_inicio);
      SET v_impuesto = ROUND(v_subtotal * 0.13, 2);

      INSERT INTO reservas (id_usuario, id_vehiculo, id_seguro, id_sede_retiro, id_sede_devolucion,
        fecha_inicio, fecha_fin, hora_retiro, subtotal, impuesto, precio_total)
      VALUES (p_usuario, p_vehiculo, p_seguro, p_retiro, p_devolucion,
        p_inicio, p_fin, p_hora, v_subtotal, v_impuesto, v_subtotal + v_impuesto);
      SET v_ocupado = LAST_INSERT_ID();
      COMMIT;
      SELECT v_ocupado AS resultado;
    END IF;
  END IF;
END$$

-- Modifica una reserva activa y sin pagar, y recalcula el total
-- Devuelve 1, 0 si esta ocupado, -1 si el vehiculo no existe, -2 si no se puede modificar
DROP PROCEDURE IF EXISTS sp_reserva_modificar$$
CREATE PROCEDURE sp_reserva_modificar(IN p_id INT, IN p_vehiculo INT, IN p_seguro INT, IN p_retiro INT,
  IN p_devolucion INT, IN p_inicio DATE, IN p_fin DATE, IN p_hora TIME)
BEGIN
  DECLARE v_estado VARCHAR(20) DEFAULT '';
  DECLARE v_actual INT DEFAULT 0;
  DECLARE v_precio DECIMAL(10,2) DEFAULT NULL;
  DECLARE v_seguro DECIMAL(10,2) DEFAULT 0;
  DECLARE v_subtotal DECIMAL(12,2);
  DECLARE v_impuesto DECIMAL(12,2);
  DECLARE v_resultado INT DEFAULT 1;
  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    RESIGNAL;
  END;

  START TRANSACTION;
  SELECT estado, id_vehiculo INTO v_estado, v_actual FROM reservas WHERE id_reserva = p_id FOR UPDATE;
  SELECT precio_dia INTO v_precio FROM vehiculos
  WHERE id_vehiculo = p_vehiculo AND (activo = 1 OR id_vehiculo = v_actual) FOR UPDATE;

  IF v_estado NOT IN ('pendiente', 'confirmada')
     OR EXISTS (SELECT 1 FROM pagos WHERE id_reserva = p_id AND estado = 'pagado') THEN
    SET v_resultado = -2;
  ELSEIF v_precio IS NULL THEN
    SET v_resultado = -1;
  ELSEIF EXISTS (SELECT 1 FROM reservas
      WHERE id_vehiculo = p_vehiculo AND id_reserva <> p_id AND estado IN ('pendiente', 'confirmada')
        AND fecha_inicio <= p_fin AND fecha_fin >= p_inicio) THEN
    SET v_resultado = 0;
  ELSE
    SELECT precio_dia INTO v_seguro FROM seguros WHERE id_seguro = p_seguro;
    SET v_subtotal = (v_precio + v_seguro) * DATEDIFF(p_fin, p_inicio);
    SET v_impuesto = ROUND(v_subtotal * 0.13, 2);

    UPDATE reservas SET id_vehiculo = p_vehiculo, id_seguro = p_seguro, id_sede_retiro = p_retiro,
      id_sede_devolucion = p_devolucion, fecha_inicio = p_inicio, fecha_fin = p_fin, hora_retiro = p_hora,
      subtotal = v_subtotal, impuesto = v_impuesto, precio_total = v_subtotal + v_impuesto
    WHERE id_reserva = p_id;
    UPDATE pagos SET monto = v_subtotal + v_impuesto WHERE id_reserva = p_id AND estado = 'pendiente';
  END IF;

  COMMIT;
  SELECT v_resultado AS resultado;
END$$

-- Lista reservas con sus datos relacionados. Con 0 o vacio no aplica el filtro
DROP PROCEDURE IF EXISTS sp_reserva_listar$$
CREATE PROCEDURE sp_reserva_listar(IN p_id INT, IN p_usuario INT, IN p_buscar VARCHAR(100), IN p_estado VARCHAR(20))
BEGIN
  SELECT r.*, CONCAT(v.marca, ' ', v.modelo, ' ', v.anio) AS vehiculo,
    u.nombre, u.apellidos, u.correo, s.nombre AS seguro,
    sr.nombre AS sede_retiro, sd.nombre AS sede_devolucion,
    COALESCE((SELECT p.estado FROM pagos p WHERE p.id_reserva = r.id_reserva
      ORDER BY p.id_pago DESC LIMIT 1), 'sin pago') AS estado_pago
  FROM reservas r
  INNER JOIN usuarios u ON u.id_usuario = r.id_usuario
  INNER JOIN vehiculos v ON v.id_vehiculo = r.id_vehiculo
  INNER JOIN seguros s ON s.id_seguro = r.id_seguro
  INNER JOIN sedes sr ON sr.id_sede = r.id_sede_retiro
  INNER JOIN sedes sd ON sd.id_sede = r.id_sede_devolucion
  WHERE (p_id = 0 OR r.id_reserva = p_id)
    AND (p_usuario = 0 OR r.id_usuario = p_usuario)
    AND (p_estado = '' OR r.estado = p_estado)
    AND (p_buscar = '' OR CONCAT(u.nombre, ' ', u.apellidos, ' ', u.correo, ' ', v.marca, ' ', v.modelo)
      LIKE CONCAT('%', p_buscar, '%'))
  ORDER BY r.id_reserva DESC;
END$$

-- Cambia el estado de una reserva. Al cancelar anula los pagos pendientes
-- Devuelve 1, 0 si al reactivarla el vehiculo esta ocupado o -2 si el cambio no es valido
DROP PROCEDURE IF EXISTS sp_reserva_estado$$
CREATE PROCEDURE sp_reserva_estado(IN p_id INT, IN p_estado VARCHAR(20), IN p_motivo VARCHAR(600))
BEGIN
  DECLARE v_estado VARCHAR(20) DEFAULT '';
  DECLARE v_vehiculo INT DEFAULT 0;
  DECLARE v_activo INT DEFAULT 0;
  DECLARE v_inicio DATE;
  DECLARE v_fin DATE;
  DECLARE v_resultado INT DEFAULT 1;
  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    RESIGNAL;
  END;

  START TRANSACTION;
  SELECT estado, id_vehiculo, fecha_inicio, fecha_fin INTO v_estado, v_vehiculo, v_inicio, v_fin
  FROM reservas WHERE id_reserva = p_id FOR UPDATE;
  SELECT activo INTO v_activo FROM vehiculos WHERE id_vehiculo = v_vehiculo FOR UPDATE;

  IF v_estado = 'cancelada' AND p_estado = 'pendiente' THEN
    IF v_activo = 0 OR v_inicio < CURDATE() OR EXISTS (SELECT 1 FROM reservas
        WHERE id_vehiculo = v_vehiculo AND id_reserva <> p_id AND estado IN ('pendiente', 'confirmada')
          AND fecha_inicio <= v_fin AND fecha_fin >= v_inicio) THEN
      SET v_resultado = 0;
    END IF;
  ELSEIF NOT ((v_estado = 'pendiente' AND p_estado IN ('confirmada', 'cancelada'))
      OR (v_estado = 'confirmada' AND p_estado IN ('finalizada', 'cancelada'))) THEN
    SET v_resultado = -2;
  END IF;

  IF v_resultado = 1 THEN
    UPDATE reservas SET estado = p_estado, motivo_cancelacion = p_motivo WHERE id_reserva = p_id;
    IF p_estado = 'cancelada' THEN
      UPDATE pagos SET estado = 'anulado' WHERE id_reserva = p_id AND estado = 'pendiente';
    END IF;
  END IF;

  COMMIT;
  SELECT v_resultado AS resultado;
END$$

-- Elimina una reserva. Devuelve 0 si tiene pagos registrados
DROP PROCEDURE IF EXISTS sp_reserva_eliminar$$
CREATE PROCEDURE sp_reserva_eliminar(IN p_id INT)
BEGIN
  IF EXISTS (SELECT 1 FROM pagos WHERE id_reserva = p_id) THEN
    SELECT 0 AS resultado;
  ELSE
    DELETE FROM reservas WHERE id_reserva = p_id;
    SELECT 1 AS resultado;
  END IF;
END$$

-- ---------------------- PAGOS ----------------------

-- Registra el pago total de una reserva. Si habia uno pendiente lo actualiza
-- Devuelve 0 si la reserva ya esta pagada o no esta activa
DROP PROCEDURE IF EXISTS sp_pago_registrar$$
CREATE PROCEDURE sp_pago_registrar(IN p_reserva INT, IN p_metodo VARCHAR(20), IN p_lugar VARCHAR(20),
  IN p_referencia VARCHAR(30), IN p_estado VARCHAR(20))
BEGIN
  DECLARE v_estado VARCHAR(20) DEFAULT '';
  DECLARE v_total DECIMAL(12,2) DEFAULT 0;
  DECLARE v_resultado INT DEFAULT 1;
  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    RESIGNAL;
  END;

  START TRANSACTION;
  SELECT estado, precio_total INTO v_estado, v_total FROM reservas WHERE id_reserva = p_reserva FOR UPDATE;

  IF v_estado NOT IN ('pendiente', 'confirmada')
     OR EXISTS (SELECT 1 FROM pagos WHERE id_reserva = p_reserva AND estado = 'pagado') THEN
    SET v_resultado = 0;
  ELSE
    IF EXISTS (SELECT 1 FROM pagos WHERE id_reserva = p_reserva AND estado = 'pendiente') THEN
      UPDATE pagos SET monto = v_total, metodo_pago = p_metodo, lugar = p_lugar, referencia = p_referencia,
        estado = p_estado, fecha_pago = NOW()
      WHERE id_reserva = p_reserva AND estado = 'pendiente';
    ELSE
      INSERT INTO pagos (id_reserva, monto, metodo_pago, lugar, referencia, estado)
      VALUES (p_reserva, v_total, p_metodo, p_lugar, p_referencia, p_estado);
    END IF;
    IF p_estado = 'pagado' THEN
      UPDATE reservas SET estado = 'confirmada' WHERE id_reserva = p_reserva;
    END IF;
  END IF;

  COMMIT;
  SELECT v_resultado AS resultado;
END$$

DROP PROCEDURE IF EXISTS sp_pago_listar$$
CREATE PROCEDURE sp_pago_listar(IN p_id INT, IN p_estado VARCHAR(20))
BEGIN
  SELECT p.*, u.nombre, u.apellidos, CONCAT(v.marca, ' ', v.modelo, ' ', v.anio) AS vehiculo
  FROM pagos p
  INNER JOIN reservas r ON r.id_reserva = p.id_reserva
  INNER JOIN usuarios u ON u.id_usuario = r.id_usuario
  INNER JOIN vehiculos v ON v.id_vehiculo = r.id_vehiculo
  WHERE (p_id = 0 OR p.id_pago = p_id) AND (p_estado = '' OR p.estado = p_estado)
  ORDER BY p.id_pago DESC;
END$$

-- Cambia el estado de un pago: pendiente a pagado o anulado, y pagado a reembolsado
DROP PROCEDURE IF EXISTS sp_pago_estado$$
CREATE PROCEDURE sp_pago_estado(IN p_id INT, IN p_estado VARCHAR(20))
BEGIN
  DECLARE v_filas INT DEFAULT 0;
  UPDATE pagos SET estado = p_estado
  WHERE id_pago = p_id
    AND ((estado = 'pendiente' AND p_estado IN ('pagado', 'anulado'))
      OR (estado = 'pagado' AND p_estado = 'reembolsado'));
  SET v_filas = ROW_COUNT();
  IF v_filas = 1 AND p_estado = 'pagado' THEN
    UPDATE reservas SET estado = 'confirmada'
    WHERE estado = 'pendiente' AND id_reserva = (SELECT id_reserva FROM pagos WHERE id_pago = p_id);
  END IF;
  SELECT v_filas AS resultado;
END$$

-- Elimina un pago que no haya movido dinero
DROP PROCEDURE IF EXISTS sp_pago_eliminar$$
CREATE PROCEDURE sp_pago_eliminar(IN p_id INT)
BEGIN
  DELETE FROM pagos WHERE id_pago = p_id AND estado IN ('pendiente', 'anulado');
  SELECT ROW_COUNT() AS resultado;
END$$

-- ---------------------- PANEL ----------------------

DROP PROCEDURE IF EXISTS sp_panel_resumen$$
CREATE PROCEDURE sp_panel_resumen()
BEGIN
  SELECT
    (SELECT COUNT(*) FROM vehiculos WHERE activo = 1) AS vehiculos,
    (SELECT COUNT(*) FROM usuarios WHERE activo = 1) AS usuarios,
    (SELECT COUNT(*) FROM reservas) AS reservas,
    (SELECT COUNT(*) FROM reservas WHERE estado = 'pendiente') AS pendientes,
    (SELECT COALESCE(SUM(monto), 0) FROM pagos WHERE estado = 'pagado') AS ingresos;
END$$

-- Los cinco vehiculos con mas reservas
DROP PROCEDURE IF EXISTS sp_panel_mas_alquilados$$
CREATE PROCEDURE sp_panel_mas_alquilados()
BEGIN
  SELECT CONCAT(v.marca, ' ', v.modelo, ' ', v.anio) AS vehiculo, COUNT(*) AS total
  FROM reservas r INNER JOIN vehiculos v ON v.id_vehiculo = r.id_vehiculo
  WHERE r.estado <> 'cancelada'
  GROUP BY v.id_vehiculo, v.marca, v.modelo, v.anio
  ORDER BY total DESC, vehiculo
  LIMIT 5;
END$$

DELIMITER ;
