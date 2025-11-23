<?php
// #######################################################
// PÁGINA DE ESCANEO DE CÓDIGO QR
// #######################################################

// 1. Incluir la configuración
require_once 'config.php';

// 2. Control de Sesión: Asegurarse de que haya un usuario logueado
if (!isset($_SESSION['usuario_id'])) {
    // Si no hay sesión, redirigir al login
    header('Location: login.php');
    exit();
}

// Nota: Aquí se podría añadir una verificación para ver si el usuario ya completó el QR.
// Por simplicidad, asumiremos que siempre se puede escanear de nuevo.

$mensaje_error = '';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escanear Código de Acceso</title>
    <link rel="stylesheet" href="style.css">
    </head>
<body>
    <div class="container">
        <h1>Verificación de Acceso (Paso 2)</h1>
        <p>Por favor, escanea el código QR de acceso para obtener las credenciales WiFi.</p>

        <?php if (!empty($mensaje_error)): ?>
            <p class="error"><?php echo $mensaje_error; ?></p>
        <?php endif; ?>

        <div id="qr-reader" style="width: 100%; max-width: 400px; margin: 20px auto;">
            

[Image of a QR code scanner interface on a mobile phone screen]

            <video id="qr-video" style="width: 100%;"></video>
            <p id="scan-status">Cargando escáner...</p>
        </div>
        
        <form id="qr-form" action="proceso_qr_scan.php" method="POST" style="display: none;">
            <input type="hidden" name="qr_code" id="qr-code-input">
        </form>

        <p class="enlace-secundario">
            <a href="logout.php">Cerrar Sesión</a>
        </p>

    </div>
    
    <script src="scanner.js"></script> 
</body>
</html>