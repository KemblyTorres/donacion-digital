-- Ejecutar completo en Workbench. OJO: borra las tablas si ya existen y las vuelve a crear con los
-- datos de prueba. Sirve también para "reiniciar" la demostración.

CREATE DATABASE IF NOT EXISTS donacion_digital CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE donacion_digital;

DROP TABLE IF EXISTS solicitudes;
DROP TABLE IF EXISTS donaciones;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;


-- Usuarios (donantes, organizaciones y administrador)

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    rol ENUM('donante', 'organizacion', 'administrador') NOT NULL,
    id_organizacion VARCHAR(15) NULL,
    representante VARCHAR(100) NULL,
    estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
    intentos_fallidos INT NOT NULL DEFAULT 0,
    bloqueado_hasta DATETIME NULL,
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);


-- Categorías (las administra el administrador)

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL UNIQUE
);


-- Donaciones (las publica un donante)

CREATE TABLE donaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donante_id INT NOT NULL,
    categoria_id INT NOT NULL,
    titulo VARCHAR(80) NOT NULL,
    descripcion TEXT NULL,
    cantidad INT NOT NULL,
    estado_bien VARCHAR(30) NULL,
    provincia VARCHAR(20) NOT NULL,
    fotografia VARCHAR(255) NULL,
    estado ENUM('Disponible', 'Solicitada', 'Aceptada', 'Entregada') NOT NULL DEFAULT 'Disponible',
    fecha_publicacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donante_id) REFERENCES usuarios(id),
    FOREIGN KEY (categoria_id) REFERENCES categorias(id),
    CHECK (cantidad >= 1 AND cantidad <= 999)
);


-- Solicitudes (las envía una organización sobre una donación)

CREATE TABLE solicitudes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donacion_id INT NOT NULL,
    organizacion_id INT NOT NULL,
    motivo TEXT NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    estado ENUM('Pendiente', 'Aceptada', 'Rechazada') NOT NULL DEFAULT 'Pendiente',
    fecha_solicitud DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donacion_id) REFERENCES donaciones(id) ON DELETE CASCADE,
    FOREIGN KEY (organizacion_id) REFERENCES usuarios(id),
    UNIQUE (donacion_id, organizacion_id)
);


-- DATOS DE PRUEBA
-- Contraseñas: admin123 (administrador), donor123 (donantes), org12345 (organizaciones)


INSERT INTO usuarios (id, nombre, correo, clave, telefono, rol, id_organizacion, representante, estado, fecha_registro) VALUES
(1, 'Administrador',       'admin@donacion.com',   '$2y$10$t2R/B1PDOQwYwAD7AzFJ4elTwY9UzUw02//opcV3.UGbKbG7mp8fy', '2222-0000', 'administrador', NULL, NULL, 'Activo',   '2026-01-15 09:00:00'),
(2, 'María González',      'donante@demo.com',     '$2y$10$Xe1dys2lEUvS11.wdLe86eszTc144tITlLdKLl5c2riFk4kk8mbkq', '8888-1111', 'donante', NULL, NULL, 'Activo',   '2026-01-20 10:30:00'),
(3, 'Fundación Esperanza', 'org@demo.com',         '$2y$10$6pyCP6xzoIpJdBuYxbF3a.IO.0RALujYJHKTuA3AWYpQlnX0ZhJaK', '8888-1122', 'organizacion', '3-101-123456', 'Laura Jiménez', 'Activo',   '2026-02-03 14:15:00'),
(4, 'Carlos Méndez',       'carlos@demo.com',      '$2y$10$Xe1dys2lEUvS11.wdLe86eszTc144tITlLdKLl5c2riFk4kk8mbkq', '8777-2233', 'donante', NULL, NULL, 'Activo',   '2026-03-10 08:45:00'),
(5, 'Hogar San Martín',    'hogar@demo.com',       '$2y$10$6pyCP6xzoIpJdBuYxbF3a.IO.0RALujYJHKTuA3AWYpQlnX0ZhJaK', '2233-4455', 'organizacion', '3-002-654321', 'Marcos Solano', 'Inactivo', '2026-03-22 16:00:00'),
(6, 'Ana Rodríguez',       'ana@demo.com',         '$2y$10$Xe1dys2lEUvS11.wdLe86eszTc144tITlLdKLl5c2riFk4kk8mbkq', '6012-3344', 'donante', NULL, NULL, 'Activo',   '2026-04-01 11:20:00'),
(7, 'Banco de Alimentos',  'banco@demo.com',       '$2y$10$6pyCP6xzoIpJdBuYxbF3a.IO.0RALujYJHKTuA3AWYpQlnX0ZhJaK', '2255-6677', 'organizacion', '3-004-111222', 'Rosa Araya', 'Activo',   '2026-04-18 13:10:00'),
(8, 'Roberto Torres',      'roberto@demo.com',     '$2y$10$Xe1dys2lEUvS11.wdLe86eszTc144tITlLdKLl5c2riFk4kk8mbkq', '7099-8800', 'donante', NULL, NULL, 'Inactivo', '2026-05-07 17:40:00');

INSERT INTO categorias (id, nombre) VALUES
(1, 'Ropa y Calzado'),
(2, 'Útiles Escolares'),
(3, 'Tecnología'),
(4, 'Mobiliario'),
(5, 'Alimentos no perecederos');

INSERT INTO donaciones (id, donante_id, categoria_id, titulo, descripcion, cantidad, estado_bien, provincia, fotografia, estado, fecha_publicacion) VALUES
(1, 4, 2, 'Lote de Cuadernos y Cartucheras Escolares', '30 cuadernos cosidos nuevos de 100 páginas y paquetes de lápices para escuela primaria o comedor comunal.', 30, 'Nuevo', 'San José', NULL, 'Disponible', '2026-11-02 09:00:00'),
(2, 6, 4, 'Pupitres individuales de madera', 'Pupitres escolares en excelente condición estructural, debidamente lijados y barnizados para aula educativa.', 15, 'Usado en buen estado', 'Alajuela', NULL, 'Disponible', '2026-11-02 10:30:00'),
(3, 2, 3, 'Computadoras de escritorio para laboratorio', 'Equipos con procesador Core i3, teclado y monitor, completamente funcionales para talleres comunales o secundaria.', 5, 'Usado en buen estado', 'Cartago', NULL, 'Solicitada', '2026-11-03 08:15:00'),
(4, 6, 1, 'Ropa infantil surtida para niñas y niños (3 a 8 años)', 'Lote de camisetas, pantalones y suéteres limpios y clasificados en excelente estado para familias vulnerables.', 40, 'Usado en buen estado', 'Puntarenas', NULL, 'Disponible', '2026-11-03 15:00:00'),
(5, 4, 5, 'Cajas de arroz, frijoles y atún en lata', 'Víveres no perecederos con fecha de vencimiento mayor a 8 meses, empacados en cajas listas para entregar.', 25, 'Nuevo', 'Heredia', NULL, 'Disponible', '2026-11-04 09:45:00'),
(6, 2, 4, 'Mesas y sillas de comedor comunal', 'Cuatro mesas plegables y veinte sillas plásticas en buen estado, ideales para un salón comunal.', 24, 'Usado con detalles', 'Guanacaste', NULL, 'Disponible', '2026-11-04 14:20:00');

INSERT INTO solicitudes (id, donacion_id, organizacion_id, motivo, telefono, estado, fecha_solicitud) VALUES
(1, 3, 3, 'Equipamiento de un centro comunitario en Guararí de Heredia para talleres de computación a jóvenes de la zona.', '8888-1122', 'Pendiente', '2026-11-05 10:00:00');

SELECT 'Base de datos lista' AS resultado;