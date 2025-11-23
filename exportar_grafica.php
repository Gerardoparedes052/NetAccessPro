<?php
// #######################################################
// PROCESO DE EXPORTACIÓN DE DATOS DE GRÁFICAS (CSV)
// #######################################################

// 1. Incluir la seguridad y la conexión
require_once 'seguridad.php'; 
require_once 'db_conexion.php'; 

// --- CONSULTA SQL A EXPORTAR (Reporte de Uso por Mes) ---
$query = "
    SELECT 
        YEAR(fecha_hora) AS Año,
        MONTH(fecha_hora) AS Mes,
        COUNT(*) AS TotalEventos
    FROM RegistrosUso
    GROUP BY Año, Mes
    ORDER BY Año DESC, Mes DESC;
";

try {
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 2. Configurar las cabeceras para forzar la descarga del archivo CSV
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="reporte_uso_mensual_' . date('Ymd') . '.csv"');
    header('Pragma: no-cache');
    header('Expires: 0');

    // 3. Crear el manejador de archivo de salida (output)
    $output = fopen('php://output', 'w');
    
    // Configurar para usar coma (,) como separador y punto (.) como delimitador de texto
    // fputcsv($output, array('Título 1', 'Título 2', ...));

    // 4. Escribir los encabezados (Nombres de las columnas)
    if (!empty($resultados)) {
        // Obtenemos las claves del primer registro para usarlas como encabezados
        $encabezados = array_keys($resultados[0]);
        fputcsv($output, $encabezados);
    }

    // 5. Escribir las filas de datos
    foreach ($resultados as $fila) {
        // fputcsv escribe una fila de datos en formato CSV
        fputcsv($output, $fila);
    }

    // 6. Cerrar el manejador de archivo
    fclose($output);
    exit();

} catch (PDOException $e) {
    // Manejo de errores de la base de datos durante la exportación
    // En caso de fallo, redirigir al dashboard con un mensaje de error
    error_log("Error de exportación CSV: " . $e->getMessage());
    // No podemos redirigir después de enviar cabeceras, así que mostramos un error simple.
    die("Error al generar el archivo de exportación. Consulta el log del servidor.");
}

?>