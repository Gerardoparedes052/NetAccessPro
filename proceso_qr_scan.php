<?php
// #######################################################
// PROCESO DE VALIDACIÓN DE CÓDIGO QR
// #######################################################

// 1. Incluir la configuración y la conexión
require_once 'config.php';
require_once 'db_conexion.php'; 

// 2. Control de Sesión: Asegurarse de que el usuario esté autenticado
if (!isset($_SESSION['usuario_id'])) {
    // Si no hay sesión, redirigir al login
    header('Location: login.php');
    exit();
}

// Asegurarse de que el código QR fue enviado por POST
if (!isset($_POST['qr_code']) || empty($_POST['qr_code'])) {
    // Redirigir de vuelta al escáner con un mensaje de error si no hay código
    header('Location: qr_scanner.php?error=no_code');
    exit();
}

$codigo_escaneado = trim($_POST['qr_code']);
$usuario_id = $_SESSION['usuario_id'];
$ip = $_SERVER['REMOTE_ADDR'] ?? 'Desconocida';
$mensaje_error = 'Código QR inválido o expirado. Inténtalo de nuevo.';

try {
    // 3. Obtener la clave de acceso QR correcta de la base de datos
    // La configuración siempre está en el registro con id_config = 1
    $stmt = $conn->prepare("SELECT clave_acceso_qr, nombre_red_wifi, contrasena_wifi FROM ConfiguracionAcceso WHERE id_config = 1");
    $stmt->execute();
    $config = $stmt->fetch();

    if (!$config) {
        // Esto indica un problema grave en la configuración inicial de la BD
        $mensaje_error = "Error crítico de configuración del sistema.";
        // En un entorno real, se debería registrar este error.
        header('Location: qr_scanner.php?error=system_fail');
        exit();
    }
    
    $clave_correcta = $config['clave_acceso_qr'];

    // 4. Comparar el código escaneado con la clave correcta
    if ($codigo_escaneado === $clave_correcta) {
        
        // --- VALIDACIÓN QR EXITOSA ---

        // 5. Registrar el evento de USO (QR_SCAN) en RegistrosUso
        $stmt = $conn->prepare("INSERT INTO RegistrosUso (usuario_id, tipo_evento, ip_acceso) VALUES (?, 'QR_SCAN', ?)");
        $stmt->execute([$usuario_id, $ip]);

        // 6. Guardar las credenciales en la sesión para mostrarlas
        $_SESSION['wifi_data'] = [
            'nombre' => $config['nombre_red_wifi'],
            'contrasena' => $config['contrasena_wifi']
        ];
        
        // 7. Redirigir al usuario a la página que mostrará las credenciales
        header('Location: credenciales_wifi.php');
        exit();

    } else {
        // Código escaneado NO coincide
        header('Location: qr_scanner.php?error=invalid_qr');
        exit();
    }

} catch (PDOException $e) {
    // Manejo de errores de la base de datos
    // Loguear el error y mostrar un mensaje seguro al usuario
    // echo $e->getMessage(); // Solo para debugging
    header('Location: qr_scanner.php?error=db_fail');
    exit();
}

// Si la lógica llega aquí, redirigir por defecto
header('Location: qr_scanner.php');
exit();
?>