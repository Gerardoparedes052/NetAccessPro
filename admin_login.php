<?php
// #######################################################
// PÁGINA DE INICIO DE SESIÓN DEL ADMINISTRADOR
// #######################################################

// 1. Incluir la configuración y la conexión
require_once 'config.php';
require_once 'db_conexion.php'; 

// 2. Definir una variable de sesión específica para el administrador
define('ADMIN_SESSION_KEY', 'admin_id');

// 3. Si el administrador ya está logueado, redirigir al dashboard
if (isset($_SESSION[ADMIN_SESSION_KEY])) {
    header('Location: admin_dashboard.php');
    exit();
}

$error_message = '';

// 4. Procesar el formulario de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_usuario = trim($_POST['nombre_usuario'] ?? '');
    $contrasena_plana = $_POST['contrasena'] ?? '';

    if (empty($nombre_usuario) || empty($contrasena_plana)) {
        $error_message = "Por favor, introduce usuario y contraseña.";
    } else {
        try {
            // 5. Buscar al administrador por nombre de usuario
            $stmt = $conn->prepare("SELECT id_admin, contrasena_hash FROM Administradores WHERE nombre_usuario = ?");
            $stmt->execute([$nombre_usuario]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($contrasena_plana, $admin['contrasena_hash'])) {
                
                // --- LOGIN EXITOSO ---
                
                // 6. Crear la sesión de administrador
                $_SESSION[ADMIN_SESSION_KEY] = $admin['id_admin'];
                
                // 7. Redirigir al dashboard
                header('Location: admin_dashboard.php');
                exit();
                
            } else {
                // Credenciales incorrectas
                $error_message = "Credenciales de administrador inválidas.";
            }
        } catch (PDOException $e) {
            // Manejo de errores de la base de datos
            $error_message = "Error en el sistema de login. Intenta más tarde.";
            // En un entorno de producción, registrar $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrador</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>👑 Acceso Administrador</h1>

        <?php if (!empty($error_message)): ?>
            <p class="error"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <form action="admin_login.php" method="POST">
            <div class="form-group">
                <label for="nombre_usuario">Usuario Admin:</label>
                <input type="text" id="nombre_usuario" name="nombre_usuario" required>
            </div>
            
            <div class="form-group">
                <label for="contrasena">Contraseña:</label>
                <input type="password" id="contrasena" name="contrasena" required>
            </div>
            
            <button type="submit">Acceder al Panel</button>
        </form>

        <p class="enlace-secundario">
            <a href="login.php">Volver al Login de Usuarios</a>
        </p>

    </div>
</body>
</html>