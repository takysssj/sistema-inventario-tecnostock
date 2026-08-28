-- =========================================================
-- Sistema de Inventario TecnoStock - Script de Base de Datos
-- =========================================================

CREATE DATABASE IF NOT EXISTS tecnostock
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE tecnostock;

-- ---------------------------------------------------------
-- Tabla: usuario
-- ---------------------------------------------------------
CREATE TABLE usuario (
    id_usuario  INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    correo      VARCHAR(150) NOT NULL UNIQUE,
    clave       VARCHAR(255) NOT NULL,   -- se guarda con password_hash() en PHP, nunca en texto plano
    estado      TINYINT(1) NOT NULL DEFAULT 1  -- 1 = activo, 0 = inactivo
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: categoria
-- ---------------------------------------------------------
CREATE TABLE categoria (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(100) NOT NULL,
    descripcion  VARCHAR(255),
    estado       TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: producto
-- ---------------------------------------------------------
CREATE TABLE producto (
    id_producto   INT AUTO_INCREMENT PRIMARY KEY,
    codigo        VARCHAR(50) NOT NULL UNIQUE,
    nombre        VARCHAR(150) NOT NULL,
    descripcion   VARCHAR(255),
    precio        DECIMAL(10,2) NOT NULL DEFAULT 0 CHECK (precio >= 0),
    stock_actual  INT NOT NULL DEFAULT 0 CHECK (stock_actual >= 0),
    stock_minimo  INT NOT NULL DEFAULT 0 CHECK (stock_minimo >= 0),
    estado        TINYINT(1) NOT NULL DEFAULT 1,  -- 1 = activo, 0 = desactivado (no se elimina)
    id_categoria  INT NOT NULL,
    FOREIGN KEY (id_categoria) REFERENCES categoria(id_categoria)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: movimiento
-- ---------------------------------------------------------
CREATE TABLE movimiento (
    id_movimiento INT AUTO_INCREMENT PRIMARY KEY,
    fecha_hora    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    tipo          ENUM('entrada', 'salida') NOT NULL,
    cantidad      INT NOT NULL CHECK (cantidad > 0),
    observacion   VARCHAR(255),
    id_producto   INT NOT NULL,
    id_usuario    INT NOT NULL,
    FOREIGN KEY (id_producto) REFERENCES producto(id_producto),
    FOREIGN KEY (id_usuario)  REFERENCES usuario(id_usuario)
) ENGINE=InnoDB;

-- =========================================================
-- Datos de prueba
-- =========================================================

-- Usuario de prueba (clave: "123456" hasheada con password_hash en PHP)
-- OJO: este hash de ejemplo corresponde a la clave "123456"
INSERT INTO usuario (nombre, correo, clave, estado) VALUES
('Alexa Encargada', 'alexa@tecnostock.cl', '$2y$10$examplehashreemplazaresto', 1);

-- Categorías de prueba
INSERT INTO categoria (nombre, descripcion, estado) VALUES
('Audio', 'Audífonos, parlantes y accesorios de sonido', 1),
('Cómputo', 'Accesorios para notebooks y PC', 1),
('Cargadores', 'Cables y cargadores', 1);

-- Productos de prueba
INSERT INTO producto (codigo, nombre, descripcion, precio, stock_actual, stock_minimo, estado, id_categoria) VALUES
('AUD-001', 'Audífonos Bluetooth X200', 'Audífonos inalámbricos con cancelación de ruido', 29990, 15, 5, 1, 1),
('COM-001', 'Mouse inalámbrico M100', 'Mouse óptico inalámbrico 2.4GHz', 8990, 3, 5, 1, 2),
('CAR-001', 'Cargador USB-C 30W', 'Cargador rápido tipo C', 12990, 20, 8, 1, 3),
('AUD-002', 'Parlante portátil BoomBox', 'Parlante Bluetooth resistente al agua', 34990, 2, 5, 1, 1);

-- Movimientos de prueba
INSERT INTO movimiento (tipo, cantidad, observacion, id_producto, id_usuario) VALUES
('entrada', 20, 'Compra inicial a proveedor', 1, 1),
('salida', 5, 'Venta mostrador', 1, 1),
('entrada', 5, 'Reposición de stock', 2, 1),
('salida', 2, 'Venta online', 2, 1);
