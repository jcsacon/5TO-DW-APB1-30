<?php
/**
 * Configuración de Base de Datos
 * Portafolio Jhon Sacon
 */

// Configuración para XAMPP Local
/*
define('DB_HOST', 'localhost');
define('DB_USER', 'sacon');
define('DB_PASS', 'D3s4rroll0W3B');
define('DB_NAME', 'mensajes_pjs');
*/
// Configuración para Hosting (descomentar cuando subas al hosting)

define('DB_HOST', 'sql204.infinityfree.com');
define('DB_USER', 'if0_40487658');
define('DB_PASS', 'UTPLJCSACON2025');
define('DB_NAME', 'if0_40487658_mensajes_pjs');

/**
 * Crear conexión a la base de datos
 */
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Verificar conexión
    if ($conn->connect_error) {
        throw new Exception("Error de conexión: " . $conn->connect_error);
    }
    
    // Establecer charset UTF-8
    $conn->set_charset("utf8mb4");
    
    return $conn;
}

/**
 * Cerrar conexión a la base de datos
 */
function closeConnection($conn) {
    if ($conn) {
        $conn->close();
    }
}
?>
