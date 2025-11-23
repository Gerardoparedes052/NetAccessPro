<?php
// #######################################################
// CONEXIÓN A LA BASE DE DATOS USANDO PDO
// #######################################################

// Incluir la configuración para acceder a las constantes (DB_HOST, DB_NAME, etc.)
require_once 'config.php';

// Variable global para la conexión a la BD
global $conn;

try {
    // 1. Construir la cadena DSN (Data Source Name)
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    
    // 2. Opciones de PDO: 
    // - ERRMODE_EXCEPTION: Lanza excepciones en caso de error (buena práctica).
    // - ATTR_DEFAULT_FETCH_MODE: Por defecto, devuelve arrays asociativos.
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    // 3. Crear la instancia de PDO (la conexión)
    $conn = new PDO($dsn, DB_USER, DB_PASS, $options);

} catch (\PDOException $e) {
    // En caso de error de conexión, detener el script y mostrar un mensaje
    // En un entorno de producción, este mensaje debe ser genérico por seguridad.
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

// Nota: La variable $conn ahora contiene el objeto de conexión 
// y estará disponible para cualquier archivo que incluya este script.

?>