<?php
// #######################################################
// CONFIGURACIÓN DE LA BASE DE DATOS Y DEL SISTEMA
// #######################################################

// --- PARÁMETROS DE CONEXIÓN A LA BASE DE DATOS (MySQL/MariaDB) ---

// Nombre del host de la base de datos (generalmente 'localhost' en entornos de desarrollo)
define('DB_HOST', 'localhost');

// Nombre de la base de datos (Ej: 'sistema_qr_wifi')
define('DB_NAME', 'infocentro_db'); 

// Nombre de usuario para la conexión a la base de datos
define('DB_USER', 'gerardo'); 

// Contraseña para el usuario de la base de datos
// ¡ADVERTENCIA! Nunca uses contraseñas sensibles en repositorios públicos.
define('DB_PASS', 'gerardo052'); 

// --- CLAVE SECRETA DEL SISTEMA ---

// Esta es la clave que el usuario debe escanear. 
// La guardamos aquí como una constante de seguridad adicional 
// y para referencia rápida del sistema (aunque también está en la BD).
define('QR_ACCESS_KEY', 'V9Xw@tXPAhnj#wV7dr0N');

// --- OTROS PARÁMETROS ---

// Ruta base del sistema (útil para redirecciones)
define('BASE_URL', 'http://localhost/plantilla/'); 

// Iniciar la sesión al cargar la configuración (necesario para la autenticación)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

?>