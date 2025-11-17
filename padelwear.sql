-- Dump corregido para padelwear con rol añadido
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

DROP DATABASE IF EXISTS padelwear;
CREATE DATABASE IF NOT EXISTS padelwear CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE padelwear;

-- Tabla usuarios (AÑADIDO CAMPO ROL)
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `usuario` VARCHAR(100) NOT NULL,
  `pass` VARCHAR(255) NOT NULL,
  `nombre` VARCHAR(255) DEFAULT NULL,
  `rol` ENUM('admin','user') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario_unico` (`usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Usuario administrador por defecto (password = admin123)
INSERT INTO `usuarios` (`id`, `usuario`, `pass`, `nombre`, `rol`) VALUES
(1, 'admin', '$2y$10$AQ0oF0Kf6csNda2SzZ5tGOUXG8WbLNeFskvru/Gx5zLd4wwHAGKXK', 'Administrador Padel', 'admin'),
(2, 'mariocaro', '$2y$10$xkoGq1y4Fcfx.hbqc74SDewX11W/xi9.R4SSpeUf0RlkyA08gb856', 'Mario Caro Caro', 'user');

-- Tabla productos
CREATE TABLE IF NOT EXISTS `productos` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(255) DEFAULT NULL,
  `descripcion` TEXT DEFAULT NULL,
  `precio` DECIMAL(10,2) DEFAULT NULL,
  `stock` INT(11) DEFAULT NULL,
  `imagen` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabla pedidos
CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` INT(11) NOT NULL,
  `id_producto` INT(11) NOT NULL,
  `cantidad` INT(11) NOT NULL DEFAULT 1,
  `fecha_pedido` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `estado` VARCHAR(50) DEFAULT 'Procesando...',
  PRIMARY KEY (`id`),
  KEY `id_usuario` (`id_usuario`),
  KEY `id_producto` (`id_producto`),
  CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `pedidos_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Datos productos (igual que tu dump)
INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `stock`, `imagen`) VALUES
(1, 'Pala Bullpadel XPLO', 'La pala Bullpadel XPLO...', 214.50, 5, 'bullpadel1.jpg'),
(2, 'Pala Bullpadel Vertex 4.0', 'La pala Bullpadel Vertex...', 215.95, 5, 'bullpadel2.jpg'),
(3, 'Pala Adipower', 'La pala Adipower de Adidas...', 175.95, 5, 'adipower1.jpg'),
(4, 'Short Bullpadel Mujer', 'Short de mujer...', 24.50, 10, 'shortBull1.jpg'),
(5, 'Sudadera Bullpadel Unisex', 'La sudadera más versátil...', 35.95, 10, 'sudaderaBull1.jpg'),
(6, 'Camiseta Bullpadel Unisex', 'Camiseta Bullpadel...', 22.95, 15, 'camisetaBull1.jpg'),
(7, 'Paletero Nox Verde', 'El paletero de Nox...', 43.95, 5, 'mochillaNox1.jpg'),
(8, 'Paletero Nox Rojo', 'El paletero rojo...', 43.95, 5, 'mochillaNox2.jpg'),
(9, 'Paletero Bullpadel Negro', 'El paletero negro...', 73.95, 5, 'mochilaBull1.jpg'),
(10, 'Zapatillas Bullpadel G+', 'Conoce la comodidad real...', 75.95, 15, 'zapatoBull1.jpg'),
(11, 'Zapatillas Bullpadel XPRO', 'El diseño del par...', 93.95, 15, 'zapatoBull2.jpg'),
(12, 'Zapatillas Adidas Adizero', 'Llama la atención...', 94.95, 15, 'zapatoAdidas1.jpg');

-- Pedidos
INSERT INTO `pedidos` (`id_usuario`, `id_producto`, `cantidad`, `fecha_pedido`, `estado`) VALUES
(2, 1, 2, '2025-05-01 10:00:00', 'Completado'),
(2, 2, 1, '2025-05-02 11:30:00', 'Completado'),
(2, 1, 1, '2025-05-03 09:20:00', 'Completado'),
(2, 3, 3, '2025-05-04 14:45:00', 'Completado'),
(2, 10, 1, '2025-05-05 16:00:00', 'Procesando...'),
(1, 3, 2, '2025-05-06 12:10:00', 'Completado'),
(1, 11, 1, '2025-05-06 13:00:00', 'Completado'),
(2, 1, 1, '2025-05-07 08:50:00', 'Completado'),
(2, 6, 4, '2025-05-08 19:00:00', 'Completado'),
(1, 6, 1, '2025-05-09 17:20:00', 'Completado');

ALTER TABLE `productos` AUTO_INCREMENT = 13;
ALTER TABLE `usuarios` AUTO_INCREMENT = 3;
ALTER TABLE `pedidos` AUTO_INCREMENT = 20;

COMMIT;
