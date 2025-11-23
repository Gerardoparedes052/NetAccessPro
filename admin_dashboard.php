<?php
// #######################################################
// PÁGINA PRINCIPAL DEL PANEL DE ADMINISTRACIÓN
// #######################################################

// 1. Incluir la función de seguridad para proteger esta página
require_once 'seguridad.php'; 

// 2. Incluir la configuración (necesario para la URL base y sesión)
require_once 'config.php';

// Los datos del admin logueado se pueden recuperar usando $_SESSION['admin_id']

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Administración</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Estilos específicos para el dashboard */
        .dashboard-links {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .dashboard-links a {
            display: block;
            padding: 15px;
            background-color: #e0f7fa; /* Azul claro */
            color: #00796b; /* Teal oscuro */
            border: 1px solid #b2ebf2;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .dashboard-links a:hover {
            background-color: #b2ebf2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bienvenido al Panel de Administración</h1>
        <p>Utiliza las siguientes herramientas para gestionar el sistema de acceso.</p>
        
        <div class="dashboard-links">
            
            <a href="gestion_credenciales.php">
                ⚙️ Gestión de Credenciales WiFi y QR
                <br><small>Modificar Nombre de Red y Contraseña</small>
            </a>
            
            <a href="graficas_uso.php">
                📊 Gráficas de Uso y Actividad
                <br><small>Ver actividad por día, semana, mes y año</small>
            </a>
            
        </div>

        <hr>

        <p class="enlace-secundario">
            <a href="admin_logout.php">Cerrar Sesión de Administrador</a>
        </p>

    </div>
</body>
</html>