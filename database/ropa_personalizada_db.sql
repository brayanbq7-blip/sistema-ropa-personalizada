CREATE DATABASE IF NOT EXISTS ropa_personalizada_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ropa_personalizada_db;

CREATE TABLE IF NOT EXISTS usuarios (
 id_usuario INT AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(100) NOT NULL,
 apellido VARCHAR(100) NOT NULL,
 usuario VARCHAR(60) NOT NULL UNIQUE,
 correo VARCHAR(150) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 rol ENUM('ADMIN','VENDEDOR','CONFECCIONISTA') NOT NULL DEFAULT 'VENDEDOR',
 activo TINYINT(1) NOT NULL DEFAULT 1,
 fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS clientes (
 id_cliente INT AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(100) NOT NULL,
 apellido VARCHAR(100) NOT NULL,
 ci VARCHAR(30) NOT NULL UNIQUE,
 telefono VARCHAR(30),
 correo VARCHAR(150),
 direccion VARCHAR(255),
 fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pedidos (
 id_pedido INT AUTO_INCREMENT PRIMARY KEY,
 id_cliente INT NOT NULL,
 id_usuario INT NOT NULL,
 codigo_seguimiento VARCHAR(40) NOT NULL UNIQUE,
 tipo_prenda VARCHAR(120) NOT NULL,
 talla VARCHAR(30),
 diseno VARCHAR(255),
 color VARCHAR(60),
 tipo_tela VARCHAR(100),
 medidas_especiales TEXT,
 cantidad INT NOT NULL DEFAULT 1,
 precio_total DECIMAL(10,2) NOT NULL DEFAULT 0,
 estado_confeccion ENUM('PENDIENTE','EN_CORTE','CONFECCIONANDO','TERMINADO') NOT NULL DEFAULT 'PENDIENTE',
 fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 fecha_entrega_estimada DATE NULL,
 observaciones TEXT,
 CONSTRAINT fk_pedido_cliente FOREIGN KEY(id_cliente) REFERENCES clientes(id_cliente),
 CONSTRAINT fk_pedido_usuario FOREIGN KEY(id_usuario) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pagos (
 id_pago INT AUTO_INCREMENT PRIMARY KEY,
 id_pedido INT NOT NULL,
 monto DECIMAL(10,2) NOT NULL,
 metodo_pago ENUM('EFECTIVO','TRANSFERENCIA','QR','OTRO') NOT NULL DEFAULT 'EFECTIVO',
 fecha_pago TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 observaciones VARCHAR(255),
 CONSTRAINT fk_pago_pedido FOREIGN KEY(id_pedido) REFERENCES pedidos(id_pedido)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS entregas (
 id_entrega INT AUTO_INCREMENT PRIMARY KEY,
 id_pedido INT NOT NULL UNIQUE,
 id_usuario INT NOT NULL,
 fecha_entrega TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 persona_recibe VARCHAR(150) NOT NULL,
 observaciones VARCHAR(255),
 CONSTRAINT fk_entrega_pedido FOREIGN KEY(id_pedido) REFERENCES pedidos(id_pedido),
 CONSTRAINT fk_entrega_usuario FOREIGN KEY(id_usuario) REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;
