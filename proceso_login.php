<?php
// #######################################################
// PROCESO DE INICIO DE SESIÓN DEL USUARIO COMÚN
// #######################################################

// 1. Incluir la configuración y la conexión
require_once 'config.php';
require_once 'db_conexion.php'; 

// Asegurarse de que el script solo se ejecute a través de una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

// Inicializar variables
$email = trim($_POST['email'] ?? '');
$contrasena_plana = $_POST['contrasena'] ?? '';
$error_message = 'Credenciales inválidas. Inténtalo de nuevo.';

// 2. Buscar al usuario por email
try {
    $stmt = $conn->prepare("SELECT id_usuario, contrasena_hash FROM UsuariosComunes WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario) {
        // 3. Verificar la contraseña
        // password_verify() compara la contraseña plana con el hash almacenado
        if (password_verify($contrasena_plana, $usuario['contrasena_hash'])) {
            
            // --- LOGIN EXITOSO ---
            
            // 4. Crear la sesión
            $_SESSION['usuario_id'] = $usuario['id_usuario'];
            
            // 5. Registrar el evento de USO (LOGIN) en RegistrosUso
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'Desconocida';
            $stmt = $conn->prepare("INSERT INTO RegistrosUso (usuario_id, tipo_evento, ip_acceso) VALUES (?, 'LOGIN', ?)");
            $stmt->execute([$usuario['id_usuario'], $ip]);
            
            // 6. Redirigir al siguiente paso del flujo: el escáner QR
            header('Location: qr_scanner.php');
            exit();
            
        } else {
            // Contraseña incorrecta
            // Nota: Mantenemos el error genérico por seguridad (no decir si es el email o la contraseña)
            // En una aplicación real, se debería manejar el mensaje de error en login.php
            // Redireccionar con un indicador de error, por ahora usaremos una simple redirección.
            header('Location: login.php?error=1');
            exit();
        }
    } else {
        // Usuario no encontrado
        header('Location: login.php?error=1');
        exit();
    }

} catch (PDOException $e) {
    // Manejo de errores de la base de datos
    // En un entorno de producción, esto debería registrarse, no mostrarse al usuario.
    $error_message = "Error en el sistema de login. Por favor, contacta a soporte.";
    // Redireccionar a login.php con un mensaje de error más seguro si es necesario.
    header('Location: login.php?error=99');
    exit();
}

// Si la lógica falló por alguna razón no capturada (debería ser raro), redirigir
header('Location: login.php');
exit();
?>