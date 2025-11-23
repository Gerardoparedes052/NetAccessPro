<?php
// #######################################################
// PÁGINA FINAL: ENTREGA DE CREDENCIALES WIFI
// #######################################################

// 1. Incluir la configuración para acceder a la sesión
require_once 'config.php';

// 2. Control de Acceso: 
// Verificar si hay una sesión de usuario Y si los datos del WiFi están disponibles
if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['wifi_data'])) {
    // Si no hay sesión o los datos no están, redirigir al inicio o al escáner
    header('Location: login.php');
    exit();
}

// 3. Recuperar los datos de la sesión
$wifi_nombre = htmlspecialchars($_SESSION['wifi_data']['nombre'] ?? 'No disponible');
$wifi_contrasena = htmlspecialchars($_SESSION['wifi_data']['contrasena'] ?? 'No disponible');

// Opcional: Eliminar los datos de la sesión después de mostrarlos si solo deben verse una vez
// unset($_SESSION['wifi_data']);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credenciales de Acceso WiFi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>✅ Acceso Concedido</h1>
        <h2>Credenciales de la Red WiFi</h2>
        
        <div class="wifi-info">
            <p><strong>Nombre de la Red (SSID):</strong></p>
            <p class="data-highlight"><?php echo $wifi_nombre; ?></p>
        </div>

        <div class="wifi-info">
            <p><strong>Contraseña:</strong></p>
            <p class="data-highlight"><?php echo $wifi_contrasena; ?></p>
        </div>
        
        <p>Utiliza esta información para conectarte a la red.</p>
        
        <hr>
        
        <p class="enlace-secundario">
            <a href="logout.php">Finalizar y Cerrar Sesión</a>
        </p>

    </div>
</body>
</html>