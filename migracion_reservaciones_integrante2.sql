-- Migración del módulo de reservaciones - Integrante 2
-- Ejecutar en phpMyAdmin sobre la base ruta_tica_rent_car.
-- Requiere haber ejecutado antes migracion_catalogo_admin.sql.

SET NAMES utf8mb4;

-- Relacionar cada reservación con el vehículo del catálogo.
SET @existe := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'reservas'
      AND COLUMN_NAME = 'id_vehiculo'
);
SET @sql := IF(@existe = 0,
    'ALTER TABLE reservas ADD COLUMN id_vehiculo INT(11) NULL AFTER id_usuario',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Guardar hora de retiro y tipo de seguro elegidos por el cliente.
SET @existe := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'reservas'
      AND COLUMN_NAME = 'hora_retiro'
);
SET @sql := IF(@existe = 0,
    'ALTER TABLE reservas ADD COLUMN hora_retiro TIME NULL AFTER lugar_devolucion',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @existe := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'reservas'
      AND COLUMN_NAME = 'seguro'
);
SET @sql := IF(@existe = 0,
    'ALTER TABLE reservas ADD COLUMN seguro ENUM(''basico'',''completo'') NOT NULL DEFAULT ''basico'' AFTER hora_retiro',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- Guardar el motivo de cancelación para consulta administrativa.
SET @existe := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'reservas'
      AND COLUMN_NAME = 'motivo_cancelacion'
);
SET @sql := IF(@existe = 0,
    'ALTER TABLE reservas ADD COLUMN motivo_cancelacion VARCHAR(600) NULL AFTER seguro',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Índice para acelerar la validación de cruces de fechas por vehículo.
SET @existe := (
    SELECT COUNT(*) FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'reservas'
      AND INDEX_NAME = 'idx_reservas_vehiculo_fechas'
);
SET @sql := IF(@existe = 0,
    'CREATE INDEX idx_reservas_vehiculo_fechas ON reservas (id_vehiculo, estado, fecha_inicio, fecha_fin)',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Crear la llave foránea si todavía no existe.
SET @existe := (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND TABLE_NAME = 'reservas'
      AND CONSTRAINT_NAME = 'fk_reservas_vehiculos_integrante2'
);
SET @sql := IF(@existe = 0,
    'ALTER TABLE reservas ADD CONSTRAINT fk_reservas_vehiculos_integrante2 FOREIGN KEY (id_vehiculo) REFERENCES vehiculos (id_vehiculo) ON UPDATE CASCADE ON DELETE SET NULL',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
