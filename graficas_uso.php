<?php
// #######################################################
// PÁGINA DE REPORTES Y GRÁFICAS DE USO DEL SISTEMA
// (6 gráficas de barra y función de descarga)
// #######################################################

require_once 'config.php';
require_once 'db_conexion.php';
require_once 'seguridad.php'; // Requiere sesión de administrador

// -------------------------------------------------------
// 1. FUNCIONES DE CONSULTA DE DATOS
// -------------------------------------------------------

/**
 * Consulta la base de datos y agrupa el conteo por el formato SQL dado.
 */
function obtener_datos_uso($conn, $formato_sql, $orden) {
    try {
        $stmt = $conn->prepare("
            SELECT $formato_sql AS Etiqueta, COUNT(*) AS TotalEventos
            FROM RegistrosUso
            GROUP BY Etiqueta
            ORDER BY $orden
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // En un entorno de producción, registrar el error
        return [];
    }
}

// -------------------------------------------------------
// 2. OBTENER DATOS PARA LAS GRÁFICAS DE BARRA (6 Tipos)
// -------------------------------------------------------

// --- Datos para Tablas y Gráfica 6: Por Día Específico ---
$datos_por_dia = obtener_datos_uso($conn, 'DATE(fecha_hora)', 'Etiqueta DESC'); 
$datos_por_semana = obtener_datos_uso($conn, 'YEAR(fecha_hora) AS anio, WEEK(fecha_hora, 1) AS semana', 'anio DESC, semana DESC');
$datos_por_mes = obtener_datos_uso($conn, 'YEAR(fecha_hora) AS anio, MONTH(fecha_hora) AS mes', 'anio DESC, mes DESC');


// --- Gráfica 1: Por Día de la Semana ---
$datos_grafica_dia_semana = obtener_datos_uso($conn, 'DAYOFWEEK(fecha_hora)', 'Etiqueta ASC');
$labels_dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
$data_dias = array_fill(0, 7, 0);

foreach ($datos_grafica_dia_semana as $row) {
    $indice = $row['Etiqueta'] - 1; 
    if ($indice >= 0 && $indice < 7) {
        $data_dias[$indice] = (int)$row['TotalEventos'];
    }
}
$js_data_dia_semana = ['labels' => $labels_dias, 'data' => $data_dias];


// --- Gráfica 2: Por Mes del Año ---
$datos_grafica_mes = obtener_datos_uso($conn, 'MONTH(fecha_hora)', 'Etiqueta ASC');
$labels_meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
$data_meses = array_fill(0, 12, 0);

foreach ($datos_grafica_mes as $row) {
    $indice = $row['Etiqueta'] - 1; 
    if ($indice >= 0 && $indice < 12) {
        $data_meses[$indice] = (int)$row['TotalEventos'];
    }
}
$js_data_mes = ['labels' => $labels_meses, 'data' => $data_meses];


// --- Gráfica 3: Por Semana del Año ---
$datos_grafica_semana = obtener_datos_uso($conn, 'WEEK(fecha_hora, 1)', 'Etiqueta ASC');
$labels_semana = array_column($datos_grafica_semana, 'Etiqueta');
$data_semana = array_column($datos_grafica_semana, 'TotalEventos');
$js_data_semana = ['labels' => $labels_semana, 'data' => array_map('intval', $data_semana)];


// --- Gráfica 4: Por Año ---
$datos_grafica_anio = obtener_datos_uso($conn, 'YEAR(fecha_hora)', 'Etiqueta ASC');
$labels_anio = array_column($datos_grafica_anio, 'Etiqueta');
$data_anio = array_column($datos_grafica_anio, 'TotalEventos');
$js_data_anio = ['labels' => $labels_anio, 'data' => array_map('intval', $data_anio)];


// --- Gráfica 5: Por Hora del Día ---
$datos_grafica_hora = obtener_datos_uso($conn, 'HOUR(fecha_hora)', 'Etiqueta ASC');
$labels_hora = array_map(fn($h) => str_pad($h, 2, '0', STR_PAD_LEFT) . ':00', range(0, 23));
$data_hora = array_fill(0, 24, 0);

foreach ($datos_grafica_hora as $row) {
    $indice = (int)$row['Etiqueta']; 
    if ($indice >= 0 && $indice < 24) {
        $data_hora[$indice] = (int)$row['TotalEventos'];
    }
}
$js_data_hora = ['labels' => $labels_hora, 'data' => $data_hora];


// --- Gráfica 6: Por Día Específico (Fecha) ---
// Usamos los datos $datos_por_dia y los revertimos para un mejor flujo visual en la gráfica (de más viejo a más nuevo)
$labels_dia_actual = array_column($datos_por_dia, 'Etiqueta');
$data_dia_actual = array_column($datos_por_dia, 'TotalEventos');
$js_data_dia_actual = [
    'labels' => array_reverse($labels_dia_actual), 
    'data' => array_map('intval', array_reverse($data_dia_actual))
];

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gráficas de Uso</title>
    <link rel="stylesheet" href="style.css">
    <!-- Incluir Chart.js para las gráficas -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        /* Estilos específicos para la página de gráficas (complementan style.css) */
        .chart-container {
            height: 350px; 
            background: white; 
        }
        .download-group .btn-download {
            background-color: #f39c12; /* Naranja para diferenciar */
        }
        .download-group .btn-download:hover {
            background-color: #e67e22;
        }
        /* Ajuste de contenedor para la página de gráficas */
        .container {
            max-width: 1200px; /* Un poco más ancho para las 3 columnas */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Reportes y Uso del Sistema</h1>

        <p>Aquí puede visualizar la actividad de los usuarios comunes, clasificada por diferentes periodos. Puede usar la opción de
            <a href="exportar_grafica.php?tipo=por_dia" class="btn-descarga">Descargar Datos CSV</a>
            para obtener los datos crudos.
        </p>
        
        <!-- ------------------------------------------------------- -->
        <!-- CONTENEDORES DE GRÁFICAS (Grid de 3x2) -->
        <!-- ------------------------------------------------------- -->
        <div class="chart-grid">
            
            <div class="report-section">
                <h2>Uso por Día de la Semana</h2>
                <div class="download-group">
                    <button class="btn-download" onclick="descargarGrafica('chartDiaSemana', 'uso_por_dia_semana')">Descargar Gráfica</button>
                </div>
                <div class="chart-container">
                    <canvas id="chartDiaSemana"></canvas>
                </div>
            </div>

            <div class="report-section">
                <h2>Uso por Mes del Año</h2>
                <div class="download-group">
                    <button class="btn-download" onclick="descargarGrafica('chartMes', 'uso_por_mes')">Descargar Gráfica</button>
                </div>
                <div class="chart-container">
                    <canvas id="chartMes"></canvas>
                </div>
            </div>

            <div class="report-section">
                <h2>Uso por Semana del Año</h2>
                <div class="download-group">
                    <button class="btn-download" onclick="descargarGrafica('chartSemana', 'uso_por_semana')">Descargar Gráfica</button>
                </div>
                <div class="chart-container">
                    <canvas id="chartSemana"></canvas>
                </div>
            </div>
            
            <div class="report-section">
                <h2>Uso por Año</h2>
                <div class="download-group">
                    <button class="btn-download" onclick="descargarGrafica('chartAnio', 'uso_por_anio')">Descargar Gráfica</button>
                </div>
                <div class="chart-container">
                    <canvas id="chartAnio"></canvas>
                </div>
            </div>
            
            <div class="report-section">
                <h2>Uso por Fecha Específica</h2>
                <div class="download-group">
                    <button class="btn-download" onclick="descargarGrafica('chartDiaActual', 'uso_por_fecha')">Descargar Gráfica</button>
                </div>
                <div class="chart-container">
                    <canvas id="chartDiaActual"></canvas>
                </div>
            </div>

            <!-- Gráfica por Hora (Ancho completo, usa grid-column: 1 / -1 en style.css) -->
            <div class="report-section chart-full-width">
                <h2>Uso por Hora del Día (Patrón de 24h)</h2>
                <div class="download-group">
                    <button class="btn-download" onclick="descargarGrafica('chartHora', 'uso_por_hora')">Descargar Gráfica</button>
                </div>
                <div class="chart-container" style="height: 400px;">
                    <canvas id="chartHora"></canvas>
                </div>
            </div>

        </div>
        
        <!-- ------------------------------------------------------- -->
        <!-- SECCIÓN DE TABLAS DE RESUMEN -->
        <!-- ------------------------------------------------------- -->

        <div class="report-section chart-full-width">
            <h2>Datos Detallados por Día</h2>
            <table>
                <thead>
                    <tr>
                        <th>Día</th>
                        <th>Total Eventos</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($datos_por_dia as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['Etiqueta']); ?></td>
                            <td><?php echo htmlspecialchars($row['TotalEventos']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <p class="enlace-secundario">
            <a href="admin_dashboard.php">Volver al Panel de Administración</a>
        </p>

    </div>

    <!-- ------------------------------------------------------- -->
    <!-- CÓDIGO JAVASCRIPT PARA RENDERIZAR Y DESCARGAR GRÁFICAS -->
    <!-- ------------------------------------------------------- -->
    <script>
        
        // --- 1. PLUGIN PARA FORZAR FONDO BLANCO EN DESCARGA ---
        const chartBackgroundPlugin = {
            id: 'chartBackground',
            beforeDraw: (chart) => {
                const ctx = chart.ctx;
                ctx.save();
                ctx.fillStyle = 'white'; // Color del fondo
                ctx.fillRect(0, 0, chart.width, chart.height);
                ctx.restore();
            }
        };

        // --- 2. FUNCIÓN DE DESCARGA ---
        function descargarGrafica(canvasId, nombreArchivo) {
            const canvas = document.getElementById(canvasId);
            
            if (canvas && typeof Chart !== 'undefined') {
                // Usa toDataURL del canvas, que ya ha sido dibujado con el plugin de fondo blanco
                const url = canvas.toDataURL('image/png');
                
                // Crea un enlace temporal para forzar la descarga
                const a = document.createElement('a');
                a.href = url;
                a.download = nombreArchivo + '_' + new Date().toISOString().slice(0, 10) + '.png';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            } else {
                console.error("No se pudo encontrar el canvas o Chart.js no está cargado.");
            }
        }


        document.addEventListener('DOMContentLoaded', function() {
            // Datos inyectados desde PHP
            const dataDiaSemana = <?php echo json_encode($js_data_dia_semana); ?>;
            const dataMes = <?php echo json_encode($js_data_mes); ?>;
            const dataSemana = <?php echo json_encode($js_data_semana); ?>;
            const dataAnio = <?php echo json_encode($js_data_anio); ?>;
            const dataHora = <?php echo json_encode($js_data_hora); ?>;
            const dataDiaActual = <?php echo json_encode($js_data_dia_actual); ?>; 

            // Función genérica para crear gráficas
            function createBarChart(elementId, chartData, title, color) {
                const ctx = document.getElementById(elementId).getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: chartData.labels,
                        datasets: [{
                            label: 'Total de Usos',
                            data: chartData.data,
                            backgroundColor: color || 'rgba(54, 162, 235, 0.7)',
                            borderColor: color ? color.replace('0.7', '1') : 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: { display: true, text: 'Conteo' },
                                ticks: {
                                    callback: function(value) {
                                        if (Number.isInteger(value)) return value;
                                    }
                                }
                            },
                            x: {
                                ticks: {
                                    // AutoSkip para gráficas con muchas barras
                                    autoSkip: (elementId === 'chartHora' || elementId === 'chartDiaActual') ? true : false,
                                    maxRotation: 45,
                                    minRotation: 45
                                }
                            }
                        },
                        plugins: {
                            // Aplicamos el plugin de fondo blanco a todas las gráficas
                            legend: { display: false },
                            title: { display: true, text: title },
                            chartBackground: {} // Referencia al plugin
                        }
                    },
                    // Registramos el plugin aquí para que esté disponible para esta instancia
                    plugins: [chartBackgroundPlugin] 
                });
            }

            // Inicialización de las 6 Gráficas
            createBarChart('chartDiaSemana', dataDiaSemana, 'Uso por Día de la Semana', 'rgba(153, 102, 255, 0.7)');
            createBarChart('chartMes', dataMes, 'Uso por Mes del Año', 'rgba(255, 99, 132, 0.7)');
            createBarChart('chartSemana', dataSemana, 'Uso por Semana del Año', 'rgba(255, 159, 64, 0.7)');
            createBarChart('chartAnio', dataAnio, 'Uso por Año', 'rgba(75, 192, 192, 0.7)');
            createBarChart('chartDiaActual', dataDiaActual, 'Uso por Fecha Específica', 'rgba(39, 174, 96, 0.7)'); 
            createBarChart('chartHora', dataHora, 'Uso por Hora del Día (24h)', 'rgba(0, 150, 136, 0.7)');
        });
    </script>
</body>
</html>