-- ============================================
-- Script de creación de base de datos: hotel_crud
-- Incluye tablas de usuarios y habitaciones
-- ============================================

-- Crear la base de datos si no existe
CREATE DATABASE IF NOT EXISTS hotel_crud;
USE hotel_crud;

-- ============================================
-- Tabla de usuarios
-- ============================================
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,          -- Identificador único
    usuario VARCHAR(50) NOT NULL UNIQUE,        -- Nombre de usuario (único)
    password VARCHAR(255) NOT NULL,             -- Contraseña hasheada con password_hash
    rol ENUM('admin','recepcionista')           -- Rol del usuario
        DEFAULT 'recepcionista'
);

-- Insertar usuario administrador inicial
-- ⚠️ IMPORTANTE: reemplazar el hash por uno generado con password_hash()
INSERT INTO usuarios (usuario, password, rol)
VALUES ('admin', '$2y$10$EjemploDeHashGeneradoConPasswordHash', 'admin');

-- ============================================
-- Tabla de habitaciones
-- ============================================
CREATE TABLE Habitacion (
    habitacion_id INT AUTO_INCREMENT PRIMARY KEY,   -- Identificador único
    numero_habitacion VARCHAR(10) UNIQUE NOT NULL,  -- Número de habitación
    tipo VARCHAR(50) NOT NULL,                      -- Tipo (Simple, Doble, Suite)
    estado VARCHAR(20) DEFAULT 'Disponible',        -- Estado (Disponible, Ocupada, Mantenimiento)
    precio_base DECIMAL(10,2) NOT NULL              -- Precio base en formato decimal
);

-- Insertar habitaciones de ejemplo
INSERT INTO Habitacion (numero_habitacion, tipo, estado, precio_base)
VALUES
    ('101', 'Simple', 'Disponible', 50.00),
    ('102', 'Doble', 'Disponible', 80.00),
    ('201', 'Suite', 'Disponible', 150.00);
