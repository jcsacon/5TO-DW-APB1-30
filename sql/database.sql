-- ============================================
-- Script de Base de Datos - Portafolio Jhon Sacon
-- ============================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS mensajes_pjs 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Usar la base de datos
USE mensajes_pjs;

-- Tabla de mensajes de contacto
CREATE TABLE IF NOT EXISTS contactos (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    INDEX idx_email (email),
    INDEX idx_fecha (fecha_envio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Consulta para ver todos los mensajes
-- SELECT * FROM contactos ORDER BY fecha_envio DESC;

-- Consulta para contar mensajes por fecha
-- SELECT DATE(fecha_envio) as fecha, COUNT(*) as total 
-- FROM contactos 
-- GROUP BY DATE(fecha_envio) 
-- ORDER BY fecha DESC;
