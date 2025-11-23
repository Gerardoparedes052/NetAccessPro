<?php
// #######################################################
// CONTROL DE ACCESO PARA EL PANEL DE ADMINISTRACIÓN
// #######################################################

// 1. Incluir la configuración para iniciar la sesión y obtener la constante ADMIN_SESSION_KEY
// Usamos el archivo de configuración que ya define el inicio de sesión.
require_once 'config.php'; 

// Definir la clave de sesión (asegurando que sea la misma usada en admin_login.php)
if (!defined('ADMIN_SESSION_KEY')) {
    define('ADMIN_SESSION_KEY', 'admin_id');
}

// 2. Verificar si la sesión de administrador existe
if (!isset($_SESSION[ADMIN_SESSION_KEY]) || empty($_SESSION[ADMIN_SESSION_KEY])) {
    
    // Si la sesión NO existe o está vacía:
    
    // a) Destruir cualquier sesión por seguridad (si aplica)
    session_unset();
    session_destroy();
    
    // b) Redirigir al formulario de login del administrador
    // Con un mensaje de error que indica que necesita iniciar sesión.
    header('Location: admin_login.php?error=acceso_denegado');
    exit();
}

// Si la sesión existe, el script continúa ejecutándose
// y el administrador tiene acceso a la página que lo incluyó.

// Nota: Para cerrar sesión, se crearía un script admin_logout.php que simplemente
// destruye la sesión y redirige a admin_login.php.

?>