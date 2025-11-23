<?php
// #######################################################
// GESTIÓN DE CREDENCIALES WIFI Y CLAVE QR POR EL ADMIN
// #######################################################

// 1. Incluir la seguridad (IMPORTANTE: Debe ir primero)
require_once 'seguridad.php'; 

// 2. Incluir la conexión a la base de datos
require_once 'db_conexion.php'; 

$mensaje_exito = '';
$mensaje_error = '';
$datos_config = [
    'clave_acceso_qr' => '',
    'nombre_red_wifi' => '',
    'contrasena_wifi' => ''
];

$admin_id = $_SESSION['admin_id']; // ID del administrador logueado

// --- PROCESAR ACTUALIZACIÓN (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuevo_nombre = trim($_POST['nombre_red_wifi'] ?? '');
    $nueva_contrasena = $_POST['contrasena_wifi'] ?? '';
    // Nota: La clave QR es la misma, pero podríamos permitir cambiarla en el futuro.
    
    if (empty($nuevo_nombre) || empty($nueva_contrasena)) {
        $mensaje_error = "El nombre de red y la contraseña WiFi no pueden estar vacíos.";
    } else {
        try {
            // 3. Actualizar la única fila de la tabla ConfiguracionAcceso (id_config = 1)
            $stmt = $conn->prepare("
                UPDATE ConfiguracionAcceso 
                SET 
                    nombre_red_wifi = ?, 
                    contrasena_wifi = ?, 
                    ultima_modificacion = NOW(),
                    admin_modificador_id = ? 
                WHERE id_config = 1
            ");
            
            if ($stmt->execute([$nuevo_nombre, $nueva_contrasena, $admin_id])) {
                $mensaje_exito = "¡Credenciales actualizadas con éxito!";
            } else {
                $mensaje_error = "No se pudo actualizar la configuración.";
            }
        } catch (PDOException $e) {
            $mensaje_error = "Error de base de datos al actualizar: " . $e->getMessage();
        }
    }
}

// --- CARGAR DATOS ACTUALES (GET o después del POST) ---
try {
    $stmt = $conn->prepare("SELECT clave_acceso_qr, nombre_red_wifi, contrasena_wifi FROM ConfiguracionAcceso WHERE id_config = 1");
    $stmt->execute();
    $config = $stmt->fetch();
    
    if ($config) {
        $datos_config = $config;
    } else {
        $mensaje_error = "Error: No se encontró la configuración inicial en la base de datos.";
    }
} catch (PDOException $e) {
    $mensaje_error = "Error al cargar la configuración: " . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Credenciales</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>⚙️ Gestión de Credenciales</h1>
        
        <?php if (!empty($mensaje_exito)): ?>
            <p class="exito"><?php echo $mensaje_exito; ?></p>
        <?php endif; ?>
        
        <?php if (!empty($mensaje_error)): ?>
            <p class="error"><?php echo $mensaje_error; ?></p>
        <?php endif; ?>

        <h2>Clave de Acceso QR (Escaner)</h2>
        <div class="wifi-info" style="text-align: center;">
            <p>Clave actual (No editable):</p>
            <p class="data-highlight"><?php echo htmlspecialchars($datos_config['clave_acceso_qr']); ?></p>
            <p><small>Este es el código que los usuarios deben escanear.</small></p>
        </div>
        
        <hr>

        <h2>Credenciales de Red WiFi</h2>
        <form action="gestion_credenciales.php" method="POST">
            <div class="form-group">
                <label for="nombre_red_wifi">Nombre de la Red WiFi (SSID):</label>
                <input type="text" id="nombre_red_wifi" name="nombre_red_wifi" 
                       value="<?php echo htmlspecialchars($datos_config['nombre_red_wifi']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="contrasena_wifi">Contraseña de la Red WiFi:</label>
                <input type="text" id="contrasena_wifi" name="contrasena_wifi" 
                       value="<?php echo htmlspecialchars($datos_config['contrasena_wifi']); ?>" required>
            </div>
            
            <button type="submit">Actualizar Credenciales</button>
        </form>

        <p class="enlace-secundario">
            <a href="admin_dashboard.php">Volver al Dashboard</a>
        </p>

    </div>
</body>
</html>