-- Target database: facturacion
-- Safe-ish idempotent schema updates for Kardex + average cost column

USE facturacion;

CREATE TABLE IF NOT EXISTS tipo_movimiento (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tipo VARCHAR(80) UNIQUE,
  INDEX idx_tipo_movimiento_tipo (tipo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS kardex (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tipo_id INT NULL,
  producto_id INT NULL,
  establecimiento_id INT NULL,
  cliente_id INT NULL,
  proveedores_id INT NULL,
  num VARCHAR(60) NULL,
  observacion VARCHAR(500) NULL,
  cantidad DECIMAL(12,2) NULL DEFAULT 0,
  costo DECIMAL(12,4) NULL DEFAULT 0,
  costop DECIMAL(12,4) NULL DEFAULT 0,
  precioventa DECIMAL(12,4) NULL DEFAULT 0,
  valortotal DECIMAL(12,2) NULL DEFAULT 0,
  stockActual INT NULL DEFAULT 0,
  fechaEmision DATE NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX IDX_KARDEX_TIPO (tipo_id),
  INDEX IDX_KARDEX_PRODUCTO (producto_id),
  INDEX IDX_KARDEX_ESTABLECIMIENTO (establecimiento_id),
  INDEX IDX_KARDEX_CLIENTE (cliente_id),
  INDEX IDX_KARDEX_PROVEEDORES (proveedores_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET @s = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE Producto ADD COLUMN costop DECIMAL(12,4) NULL DEFAULT 0',
    'SELECT 1'
  )
  FROM information_schema.columns
  WHERE table_schema = DATABASE()
    AND table_name = 'Producto'
    AND column_name = 'costop'
);
PREPARE stmt FROM @s;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @s = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE kardex ADD CONSTRAINT FK_KARDEX_TIPO FOREIGN KEY (tipo_id) REFERENCES tipo_movimiento(id) ON DELETE SET NULL',
    'SELECT 1'
  )
  FROM information_schema.table_constraints
  WHERE table_schema = DATABASE()
    AND table_name = 'kardex'
    AND constraint_name = 'FK_KARDEX_TIPO'
);
PREPARE stmt FROM @s;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @s = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE kardex ADD CONSTRAINT FK_KARDEX_PRODUCTO FOREIGN KEY (producto_id) REFERENCES Producto(id) ON DELETE SET NULL',
    'SELECT 1'
  )
  FROM information_schema.table_constraints
  WHERE table_schema = DATABASE()
    AND table_name = 'kardex'
    AND constraint_name = 'FK_KARDEX_PRODUCTO'
);
PREPARE stmt FROM @s;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @s = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE kardex ADD CONSTRAINT FK_KARDEX_ESTABLECIMIENTO FOREIGN KEY (establecimiento_id) REFERENCES Establecimiento(id) ON DELETE SET NULL',
    'SELECT 1'
  )
  FROM information_schema.table_constraints
  WHERE table_schema = DATABASE()
    AND table_name = 'kardex'
    AND constraint_name = 'FK_KARDEX_ESTABLECIMIENTO'
);
PREPARE stmt FROM @s;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @s = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE kardex ADD CONSTRAINT FK_KARDEX_CLIENTE FOREIGN KEY (cliente_id) REFERENCES Cliente(id) ON DELETE SET NULL',
    'SELECT 1'
  )
  FROM information_schema.table_constraints
  WHERE table_schema = DATABASE()
    AND table_name = 'kardex'
    AND constraint_name = 'FK_KARDEX_CLIENTE'
);
PREPARE stmt FROM @s;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @s = (
  SELECT IF(
    COUNT(*) = 0,
    'ALTER TABLE kardex ADD CONSTRAINT FK_KARDEX_PROVEEDORES FOREIGN KEY (proveedores_id) REFERENCES Proveedores(id) ON DELETE SET NULL',
    'SELECT 1'
  )
  FROM information_schema.table_constraints
  WHERE table_schema = DATABASE()
    AND table_name = 'kardex'
    AND constraint_name = 'FK_KARDEX_PROVEEDORES'
);
PREPARE stmt FROM @s;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
