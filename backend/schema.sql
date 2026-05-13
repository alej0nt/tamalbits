-- Taller #7 – Schema MySQL

CREATE DATABASE IF NOT EXISTS taller7 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE taller7;

CREATE TABLE product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    is_chicken_ears TINYINT(1) NOT NULL DEFAULT 0
);

CREATE TABLE expense (
    id INT AUTO_INCREMENT PRIMARY KEY,
    person_id VARCHAR(50) NOT NULL,
    product_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    tamalbits_earned INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES product(id)
);

-- Datos semilla
INSERT INTO product (name, price, category, is_chicken_ears) VALUES
-- Alimentación
('Orejas de pollo',     15.00, 'alimentacion', 1),
('Bandeja paisa',       12.00, 'alimentacion', 0),
('Empanadas',            3.50, 'alimentacion', 0),
('Arepas',               2.00, 'alimentacion', 0),
('Jugo natural',         3.00, 'alimentacion', 0),
('Café',                 2.50, 'alimentacion', 0),
('Pizza',               18.00, 'alimentacion', 0),
('Almuerzo corriente',   8.00, 'alimentacion', 0),
('Mercado semanal',     40.00, 'alimentacion', 0),
-- Transporte
('Bus urbano',           1.50, 'transporte',   0),
('Taxi',                 8.00, 'transporte',   0),
('Uber',                12.00, 'transporte',   0),
('Metro',                2.50, 'transporte',   0),
('Gasolina',            60.00, 'transporte',   0),
('Parqueadero',          5.00, 'transporte',   0),
-- Servicios
('Agua potable',         3.00, 'servicios',    0),
('Internet mensual',    25.00, 'servicios',    0),
('Electricidad',        35.00, 'servicios',    0),
('Gas natural',         20.00, 'servicios',    0),
('Recarga celular',      5.00, 'servicios',    0),
-- Salud
('Medicamentos',        15.00, 'salud',        0),
('Seguro médico',       50.00, 'salud',        0),
('Odontología',         80.00, 'salud',        0),
-- Entretenimiento
('Netflix',             17.00, 'entretenimiento', 0),
('Cine',                12.00, 'entretenimiento', 0),
('Videojuego',          60.00, 'entretenimiento', 0),
('Cerveza',              4.00, 'entretenimiento', 0),
('Gym mensual',         35.00, 'entretenimiento', 0),
-- Otros
('Ropa',                45.00, 'otros',        0),
('Libro',               20.00, 'otros',        0),
('Barbería',            12.00, 'otros',        0),
('Lavandería',           8.00, 'otros',        0);