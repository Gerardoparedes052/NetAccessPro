<?php
// #######################################################
// PÁGINA DE REGISTRO DE NUEVO USUARIO COMÚN
// #######################################################

// 1. Incluir la configuración y la conexión a la base de datos
require_once 'config.php';
require_once 'db_conexion.php'; 

// Variables para manejar mensajes
$mensaje_exito = '';
$mensaje_error = '';

// 2. Procesar el formulario cuando se envía por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $contrasena = $_POST['contrasena'];
    $contrasena_confirmar = $_POST['contrasena_confirmar'];

    // --- VALIDACIÓN BÁSICA ---
    if (empty($nombre) || empty($email) || empty($contrasena) || empty($contrasena_confirmar)) {
        $mensaje_error = "Todos los campos son obligatorios.";
    } elseif ($contrasena !== $contrasena_confirmar) {
        $mensaje_error = "Las contraseñas no coinciden.";
    } elseif (strlen($contrasena) < 6) {
        $mensaje_error = "La contraseña debe tener al menos 6 caracteres.";
    } else {
        // --- PREPARACIÓN DE DATOS ---
        
        // Cifrar la contraseña ANTES de guardarla en la base de datos
        // Utilizamos PASSWORD_DEFAULT (Bcrypt) para un hashing seguro.
        $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
        
        // 3. Verificar si el email ya existe
        try {
            $stmt = $conn->prepare("SELECT id_usuario FROM UsuariosComunes WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $mensaje_error = "El correo electrónico ya está registrado.";
            } else {
                // 4. Insertar el nuevo usuario en la tabla UsuariosComunes
                $stmt = $conn->prepare("INSERT INTO UsuariosComunes (nombre, email, contrasena_hash) VALUES (?, ?, ?)");
                
                if ($stmt->execute([$nombre, $email, $contrasena_hash])) {
                    $mensaje_exito = "¡Registro exitoso! Ya puedes <a href='login.php'>iniciar sesión</a>.";
                    // Opcional: Limpiar los campos después del registro exitoso
                    $nombre = $email = $contrasena = $contrasena_confirmar = '';
                } else {
                    $mensaje_error = "Error al crear la cuenta. Inténtalo de nuevo.";
                }
            }
        } catch (PDOException $e) {
            // Manejo de errores de la base de datos
            $mensaje_error = "Error en la base de datos: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Crear Cuenta</h1>

        <?php if (!empty($mensaje_exito)): ?>
            <p class="exito"><?php echo $mensaje_exito; ?></p>
        <?php endif; ?>
        
        <?php if (!empty($mensaje_error)): ?>
            <p class="error"><?php echo $mensaje_error; ?></p>
        <?php endif; ?>

        <form action="registro.php" method="POST">
            <div class="form-group">
                <label for="nombre">Nombre Completo:</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="contrasena">Contraseña:</label>
                <input type="password" id="contrasena" name="contrasena" required>
            </div>

            <div class="form-group">
                <label for="contrasena_confirmar">Confirmar Contraseña:</label>
                <input type="password" id="contrasena_confirmar" name="contrasena_confirmar" required>
            </div>
            
            <button type="submit">Registrarme</button>
        </form>

        <p class="enlace-secundario">
            ¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>.
        </p>
    </div>
</body>
</html>