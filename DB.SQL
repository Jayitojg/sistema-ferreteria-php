CREATE DATABASE ferreteria;
USE ferreteria;

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    imagen VARCHAR(255) NOT NULL
);

CREATE TABLE carrito (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(255) NOT NULL,
    nombre VARCHAR(255) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    imagen VARCHAR(255) NOT NULL,
    cantidad INT DEFAULT 1,
    fecha_agregado DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(session_id, nombre)
);

-- Productos de ejemplo (con imágenes locales)
INSERT INTO productos (nombre, precio, imagen) VALUES
('Martillo Profesional', 45.00, 'imagenes/martillo.webp'),
('Taladro Inalámbrico 18V', 389.90, 'imagenes/taladro.webp'),
('Cemento Portland 42.5kg', 28.50, 'imagenes/cemento.webp'),
('Pintura Látex Blanco 1Gal', 89.90, 'imagenes/pintura.png'),
('Escalera de Aluminio 12 pasos', 459.00, 'imagenes/escalera.jpg'),
('Juego de Llaves Bristol 12pz', 129.90, 'imagenes/llave.jpg');
ALTER TABLE productos ADD COLUMN categoria VARCHAR(100) DEFAULT 'Sin categoría';
UPDATE productos SET categoria = 'Herramientas Manuales'      WHERE nombre LIKE '%Martillo%' OR nombre LIKE '%Llaves%';
UPDATE productos SET categoria = 'Herramientas Eléctricas'   WHERE nombre LIKE '%Taladro%';
UPDATE productos SET categoria = 'Construcción'               WHERE nombre LIKE '%Cemento%';
UPDATE productos SET categoria = 'Pinturas'                   WHERE nombre LIKE '%Pintura%';
UPDATE productos SET categoria = 'Ferretería General'        WHERE nombre LIKE '%Escalera%';

-- =============================================
-- MÁS PRODUCTOS PARA TUS 5 CATEGORÍAS ACTUALES
-- =============================================

INSERT INTO productos (nombre, precio, imagen, categoria) VALUES

-- Herramientas Manuales
('Martillo de Bola 24 oz', 58.00, 'imagenes/Martillo de Bola 24 oz.jpg', 'Herramientas Manuales'),
('Martillo de Uña Curva 16 oz', 42.00, 'imagenes/martillo-de-una-curva-16-oz-truper-19710.jpg', 'Herramientas Manuales'),
('Juego de Llaves Combinadas 8-22mm 12pz', 149.90, 'imagenes/h.webp', 'Herramientas Manuales'),
('Llave Francesa 10"', 55.00, 'imagenes/20526.webp', 'Herramientas Manuales'),
('Alicate Corte Diagonal 7"', 38.00, 'imagenes/images.jpg', 'Herramientas Manuales'),
('Destornillador de Impacto con 8 puntas', 69.90, 'imagenes/imageUrl_1.webp', 'Herramientas Manuales'),
('Serrucho Profesional 20"', 62.00, 'imagenes/images (1).jpg', 'Herramientas Manuales'),
('Nivel Aluminio 24"', 65.00, 'imagenes/w=800,h=800,fit=pad.webp', 'Herramientas Manuales'),
('Metro Flexómetro 8m Antichoque', 45.00, 'imagenes/images.png', 'Herramientas Manuales'),

-- Herramientas Eléctricas
('Taladro Percutor 13mm 800W', 329.00, 'imagenes/D_NQ_NP_781342-MLU70895524137_082023-O.webp', 'Herramientas Eléctricas'),
('Atornillador Inalámbrico 12V + 2 baterías', 399.00, 'imagenes/F_16079.jpg', 'Herramientas Eléctricas'),
('Amoladora 4½" 900W Disco Incluido', 249.90, 'imagenes/F_15787.jpg', 'Herramientas Eléctricas'),
('Sierra Circular 1400W 7¼"', 359.00, 'imagenes/images (2).jpg', 'Herramientas Eléctricas'),
('Caladora 600W con Láser', 289.00, 'imagenes/images (3).jpg', 'Herramientas Eléctricas'),
('Lijadora Rotoorbital 350W', 269.00, 'imagenes/D_Q_NP_799473-MLA99974412533_112025-O.webp', 'Herramientas Eléctricas'),

-- Construcción
('Cemento Sol 42.5kg', 31.90, 'imagenes/22662.webp', 'Construcción'),
('Cemento Andino 42.5kg', 30.50, 'imagenes/109015.webp', 'Construcción'),
('Arena Gruesa por Saco', 14.00, 'imagenes/109297.webp', 'Construcción'),
('Piedra Chancada ¾" por m³', 88.00, 'imagenes/ts_image_5e6febedd57f94_48206843.jpg', 'Construcción'),
('Ladrillo Pandereta 12x20x30', 1.20, 'imagenes/ladrillo-pandereta.webp', 'Construcción'),
('Varilla Corrugada 8mm x 12m', 45.00, 'imagenes/images (4).jpg', 'Construcción'),
('Alambre Recocido #16 Rollo', 68.00, 'imagenes/images (5).jpg', 'Construcción'),

-- Pinturas
('Pintura Látex Interior Blanco 4 Galones', 279.00, 'imagenes/135939.webp', 'Pinturas'),
('Pintura Látex Exterior Gris 1 Galón', 105.00, 'imagenes/135935.webp', 'Pinturas'),
('Pintura Esmalte Sintético Negro 1/4 Galón', 38.00, 'imagenes/w=1500,h=1500,fit=pad.webp', 'Pinturas'),
('Pintura Esmalte Blanco Brillante 1 Galón', 149.00, 'imagenes/hik4.png', 'Pinturas'),
('Rodillo Antigoteo 9" + Bandeja', 35.00, 'imagenes/159570.webp', 'Pinturas'),
('Brocha Cerda Natural 4"', 28.00, 'imagenes/images (6).jpg', 'Pinturas'),
('Thinner Estándar Galón', 62.00, 'imagenes/images (7).jpg', 'Pinturas'),

-- Ferretería General
('Escalera Tijera Aluminio 8 pasos', 389.00, 'imagenes/images (8).jpg', 'Ferretería General'),
('Escalera Extensible 16 pasos', 789.00, 'imagenes/AB10751075-1.jpg', 'Ferretería General'),
('Candado Blindado 60mm', 79.90, 'imagenes/images (9).jpg', 'Ferretería General'),
('Cerradura Principal Doble Paleta', 129.00, 'imagenes/D_NQ_NP_798202-MLA42889618186_072020-O.webp', 'Ferretería General'),
('Tornillos Tirafondo 3" caja x100', 42.00, 'imagenes/images (10).jpg', 'Ferretería General'),
('Clavos para Concreto 3" x 1kg', 22.00, 'imagenes/images (11).jpg', 'Ferretería General'),
('Foco LED 15W Luz Cálida Pack x6', 59.90, 'imagenes/images (12).jpg', 'Ferretería General'),
('Extensión Eléctrica 15m con 4 tomas', 89.00, 'imagenes/imageUrl_1.jpg', 'Ferretería General');


CREATE TABLE login (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);

-- Usuario de prueba → usuario: admin | contraseña: 1234
INSERT INTO login (usuario, password) VALUES ('admin', '1234');