-- ==========================================================
-- Ruta Tica Rent a Car - Migración Integrante 3
-- Catálogo de vehículos + administración
-- Ejecutar en phpMyAdmin sobre la base `ruta_tica_rent_car`
-- (se puede ejecutar más de una vez sin romper nada)
-- ==========================================================
SET NAMES utf8mb4;

-- 1) Tabla de vehículos --------------------------------------
CREATE TABLE IF NOT EXISTS `vehiculos` (
  `id_vehiculo`   int(11) NOT NULL AUTO_INCREMENT,
  `marca`         varchar(50)  NOT NULL,
  `modelo`        varchar(50)  NOT NULL,
  `anio`          smallint(6)  NOT NULL,
  `categoria`     enum('Economico','Sedan','SUV','Pickup','Microbus') NOT NULL,
  `transmision`   enum('Manual','Automatica') NOT NULL,
  `capacidad`     tinyint(4)   NOT NULL DEFAULT 5,
  `combustible`   enum('Gasolina','Diesel','Hibrido','Electrico') NOT NULL DEFAULT 'Gasolina',
  `precio_dia`    decimal(10,2) NOT NULL,
  `imagen_url`    varchar(500) DEFAULT NULL,
  `activo`        tinyint(1)   NOT NULL DEFAULT 1,
  `fecha_registro` timestamp   NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_vehiculo`),
  KEY `idx_vehiculos_filtros` (`activo`,`categoria`,`transmision`,`precio_dia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2) Vehículos iniciales (los 6 que estaban fijos en catalogo.html)
INSERT INTO `vehiculos`
(`marca`,`modelo`,`anio`,`categoria`,`transmision`,`capacidad`,`combustible`,`precio_dia`,`imagen_url`)
SELECT * FROM (
  SELECT 'Toyota','Yaris',2023,'Economico','Automatica',5,'Gasolina',22000.00,'https://commons.wikimedia.org/wiki/Special:FilePath/Toyota_Yaris_Sport_1.5E_2023.jpg' UNION ALL
  SELECT 'Toyota','RAV4',2024,'SUV','Automatica',5,'Gasolina',42000.00,'https://commons.wikimedia.org/wiki/Special:FilePath/Toyota_RAV4_4x4_LTD_Hybrid_2024.jpg' UNION ALL
  SELECT 'Hyundai','Accent',2022,'Sedan','Manual',5,'Gasolina',20000.00,'https://commons.wikimedia.org/wiki/Special:FilePath/2022_Hyundai_Accent%2C_rear_2.5.23.jpg' UNION ALL
  SELECT 'Mitsubishi','L200',2023,'Pickup','Manual',5,'Diesel',48000.00,'https://commons.wikimedia.org/wiki/Special:FilePath/Mitsubishi_L200_Katana_CRT_2023_%2854522603668%29.jpg' UNION ALL
  SELECT 'Suzuki','Vitara',2024,'SUV','Automatica',5,'Gasolina',38000.00,'https://commons.wikimedia.org/wiki/Special:FilePath/2024_Suzuki_Vitara_%284th_generation%29_DSC_7925.jpg' UNION ALL
  SELECT 'Nissan','Versa',2023,'Sedan','Automatica',5,'Gasolina',26000.00,'https://commons.wikimedia.org/wiki/Special:FilePath/2023_Nissan_Versa_%28N18%29_IMG_3099.jpg'
) AS iniciales
WHERE NOT EXISTS (SELECT 1 FROM `vehiculos`);

-- 3) Usuarios: poder desactivar cuentas -----------------------
-- (compatible con MySQL 8 y MariaDB: solo agrega la columna si no existe)
SET @existe := (SELECT COUNT(*) FROM information_schema.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'usuarios' AND COLUMN_NAME = 'activo');
SET @sql := IF(@existe = 0,
  'ALTER TABLE `usuarios` ADD COLUMN `activo` tinyint(1) NOT NULL DEFAULT 1',
  'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 4) Contraseña del administrador de prueba -------------------
-- Estaba en texto plano ('prueba123') y el login usa password_verify(),
-- por eso el admin no podía entrar. Se guarda el hash bcrypt.
-- Contraseña de acceso: prueba123  (CÁMBIELA después de la primera sesión)
UPDATE `usuarios`
   SET `contrasena` = '$2b$12$Wo5D1PzuL2ZNvGNutubq4uZP/YOZ/qBkKO4H4wKLTb/cXt.wkFscu'
 WHERE `correo` = 'henry.prueba@rutaticar.com'
   AND `contrasena` = 'prueba123';
