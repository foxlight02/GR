
-- =========================================
-- BASE DE DATOS: crud_catalogo
-- =========================================

CREATE DATABASE IF NOT EXISTS crud_catalogo
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE crud_catalogo;

-- =========================================
-- TABLA: productos
-- =========================================

CREATE TABLE IF NOT EXISTS productos (
    id_producto INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(45) NOT NULL,
    descripcion MEDIUMTEXT NULL,
    precio DECIMAL(8,2) NULL,
    imagen VARCHAR(200) NULL,
    fecha_alta DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado TINYINT(1) NOT NULL DEFAULT 1,

    PRIMARY KEY (id_producto)
) ENGINE=InnoDB;

-- =========================================
-- TABLA: categorias
-- =========================================

CREATE TABLE IF NOT EXISTS categorias (
    id_categoria INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(255) NOT NULL,

    PRIMARY KEY (id_categoria)
) ENGINE=InnoDB;

-- =========================================
-- TABLA INTERMEDIA:
-- productos_categorias
-- =========================================

CREATE TABLE IF NOT EXISTS productos_categorias (
    id_producto INT NOT NULL,
    id_categoria INT NOT NULL,

    PRIMARY KEY (id_producto, id_categoria),

    INDEX idx_id_categoria (id_categoria),

    CONSTRAINT fk_productos_categorias_producto
        FOREIGN KEY (id_producto)
        REFERENCES productos(id_producto)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_productos_categorias_categoria
        FOREIGN KEY (id_categoria)
        REFERENCES categorias(id_categoria)
        ON DELETE CASCADE
        ON UPDATE CASCADE

) ENGINE=InnoDB;

-- =========================================
-- DATOS DE EJEMPLO PARA CATEGORIAS
-- =========================================

INSERT INTO categorias (nombre) VALUES
('Comida'),
('Bebidas'),
('Postres'),
('Promociones');

-- =========================================
-- CONSULTAR TABLAS
-- =========================================

SHOW TABLES;

-- Consultar categorias
SELECT * FROM categorias;

-- Consultar productos
SELECT * FROM productos;

-- Consultar relaciones
SELECT * FROM productos_categorias;
