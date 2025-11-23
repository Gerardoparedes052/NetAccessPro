<?php
// #######################################################
// CIERRE DE SESIÓN DEL USUARIO COMÚN
// #######################################################

// 1. Incluir la configuración para iniciar/acceder a la sesión
require_once 'config.php';

// 2. Eliminar la variable de sesión específica del usuario
// Usamos directamente 'user_id' que es la clave utilizada en proceso_login.php
if (isset($_SESSION['user_id'])) {
    unset($_SESSION['user_id']);
}

// 3. Destruir toda la sesión actual y sus datos
session_unset();
session_destroy();

// 4. Redirigir al formulario de login principal
header('Location: login.php');
exit();

?>