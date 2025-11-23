<?php
// #######################################################
// PÁGINA DE INICIO DE SESIÓN (PUNTO DE ENTRADA)
// #######################################################

// Incluir la configuración para iniciar la sesión si aún no está activa
require_once 'config.php';

// Si el usuario ya está logueado, redirigir a la página de escaneo QR
if (isset($_SESSION['usuario_id'])) {
    header('Location: qr_scanner.php');
    exit();
}

// Variables para manejar mensajes de error
$error_message = '';

// Verificar si se ha enviado el formulario de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Redirigir la lógica de procesamiento al archivo proceso_login.php
    // (Esto es solo una simulación, la lógica real se manejará en el siguiente archivo)
    
    // Por ahora, redirigimos al script que hará la validación
    require_once 'proceso_login.php';
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Iniciar Sesión</h1>

        <?php if (!empty($error_message)): ?>
            <p class="error"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label for="contrasena">Contraseña:</label>
                <input type="password" id="contrasena" name="contrasena" required>
            </div>
            
            <button type="submit">Entrar</button>
        </form>

        <p class="enlace-secundario">
            ¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a>.
        </p>
        
        <hr>
        
        <p class="enlace-admin">
            Acceso para Administradores: <a href="admin_login.php">Panel Admin</a>
        </p>

    </div>
</body>
</html>