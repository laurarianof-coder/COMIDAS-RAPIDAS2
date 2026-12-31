CREATE DATABASE IF NOT EXISTS comidas_express CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE comidas_express;
CREATE TABLE IF NOT EXISTS usuarios (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(120) NOT NULL, email VARCHAR(190) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS productos (id INT PRIMARY KEY, nombre VARCHAR(100) NOT NULL, precio INT NOT NULL);
INSERT INTO productos (id,nombre,precio) VALUES (1,'Hamburguesa clásica',18000),(2,'Pizza personal',22000),(3,'Perro caliente',15000),(4,'Jugo natural',7000) ON DUPLICATE KEY UPDATE nombre=VALUES(nombre),precio=VALUES(precio);
CREATE TABLE IF NOT EXISTS pedidos (id INT AUTO_INCREMENT PRIMARY KEY, usuario_id INT NOT NULL, direccion VARCHAR(200) NOT NULL, total INT NOT NULL, creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(usuario_id) REFERENCES usuarios(id));
CREATE TABLE IF NOT EXISTS pedido_items (id INT AUTO_INCREMENT PRIMARY KEY, pedido_id INT NOT NULL, producto_id INT NOT NULL, cantidad INT NOT NULL, precio_unitario INT NOT NULL, FOREIGN KEY(pedido_id) REFERENCES pedidos(id), FOREIGN KEY(producto_id) REFERENCES productos(id));
CREATE TABLE IF NOT EXISTS password_resets (id INT AUTO_INCREMENT PRIMARY KEY, usuario_id INT NOT NULL, token_hash CHAR(64) NOT NULL, vence_en DATETIME NOT NULL, usado_en DATETIME NULL, FOREIGN KEY(usuario_id) REFERENCES usuarios(id));
