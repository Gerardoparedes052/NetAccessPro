<?php
// #######################################################
// CIERRE DE SESIÓN DEL ADMINISTRADOR
// #######################################################

// 1. Incluir la configuración para iniciar/acceder a la sesión
require_once 'config.php';

// 2. Definir la clave de sesión (debe ser la misma que en admin_login.php y seguridad.php)
if (!defined('ADMIN_SESSION_KEY')) {
    define('ADMIN_SESSION_KEY', 'admin_id');
}

// 3. Eliminar la variable de sesión específica del administrador
if (isset($_SESSION[ADMIN_SESSION_KEY])) {
    unset($_SESSION[ADMIN_SESSION_KEY]);
}

// 4. Destruir toda la sesión actual (por si acaso)
session_unset();
session_destroy();

// 5. Redirigir al formulario de login del administrador
header('Location: admin_login.php');
exit();

?>