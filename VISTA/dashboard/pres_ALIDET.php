<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}

include_once("../../VISTA/encabezados/encabezado_pie_pres_ALIDET.php");
require_once('../../MODELO/conexion.php');

// --- Consultas globales ---
$totalProyectosResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(id_proyecto) AS total FROM proyectos"));
$finalizadosResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(id_proyecto) AS total_finalizados FROM proyectos WHERE fecha_termino IS NOT NULL"));
$sinfinalizadosResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(id_proyecto) AS total_sinfinalizados FROM proyectos WHERE fecha_termino IS NULL"));
$usuariosTotalesResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS total_usuarios FROM usuarios"));
$institucionesActivasResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS activas FROM instituciones WHERE estado = 'activa'"));
$institucionesInactivasResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS inactivas FROM instituciones WHERE estado = 'inactiva'"));

// 🔥 Traer todas las instituciones y contar proyectos
$proyectosInstitucionQuery = mysqli_query($conexion, "
    SELECT i.cct, i.nombre_Insti,
           (SELECT COUNT(*) FROM proyectos p WHERE p.id_institucion = i.cct) AS total
    FROM instituciones i
    ORDER BY i.cct
");

$institucionesLabels = [];
$institucionesCounts = [];

while ($row = mysqli_fetch_assoc($proyectosInstitucionQuery)) {
    if (preg_match('/(\d+)/', $row['nombre_Insti'], $matches)) {
        $institucionesLabels[] = "CETIS " . $matches[1];
    } else {
        $institucionesLabels[] = "CETIS " . $row['cct'];
    }
    $institucionesCounts[] = $row['total'];
}

$institucionesLabels = json_encode($institucionesLabels);
$institucionesCounts = json_encode($institucionesCounts);

// --- Obtener nombre del usuario conectado ---
$infoUsuario = ["nombre" => "Usuario"];
if (isset($_SESSION['usuario'])) {
    $usuario = $_SESSION['usuario'];
    $queryUser = mysqli_query($conexion, "SELECT nombre FROM usuarios WHERE usuario = '$usuario'");
    if ($queryUser && mysqli_num_rows($queryUser) > 0) {
        $infoUsuario = mysqli_fetch_assoc($queryUser);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard ALIDET</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Montserrat', sans-serif;
        font-size: 15px;
    }
    h1 {
        text-align: center;
        color: #bc955c;
        font-size: 36px;
        margin-top: 100px;
    }
    .cards-container {
        display: grid;
        grid-template-columns: repeat(3, minmax(240px, 1fr));
        gap: 15px;
        justify-items: center;
        width: 100%;
        max-width: 1000px;
        margin: 40px auto;
    }
    .card {
        width: 240px;
        height: 90px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-decoration: none;
        background-color: #691c32;
    }
    .chart-container {
        width: 100%;
        max-width: 1000px;
        margin: 60px auto;
    }
    canvas { width: 100% !important; height: 280px !important; }
</style>
</head>
<body>

<h1>Bienvenido <?= htmlspecialchars($infoUsuario["nombre"]) ?></h1>

<div class="cards-container">
    <div class="card"><h4>Total de Proyectos</h4><p><?= $totalProyectosResult['total'] ?> Proyectos</p></div>
    <div class="card"><h4>Proyectos Finalizados</h4><p><?= $finalizadosResult['total_finalizados'] ?> Proyectos</p></div>
    <div class="card"><h4>Proyectos en Curso</h4><p><?= $sinfinalizadosResult['total_sinfinalizados'] ?> Proyectos</p></div>
    <div class="card"><h4>Usuarios Totales</h4><p><?= $usuariosTotalesResult['total_usuarios'] ?> Usuarios</p></div>
    <div class="card"><h4>Instituciones Activas</h4><p><?= $institucionesActivasResult['activas'] ?> Activas</p></div>
    <div class="card"><h4>Instituciones Inactivas</h4><p><?= $institucionesInactivasResult['inactivas'] ?> Inactivas</p></div>
</div>

<!-- Gráfica principal -->
<div class="chart-container">
    <h3 style="text-align:center; color:#691c32; font-size:22px; margin-bottom:10px;">
        Proyectos por Plantel CETIS
    </h3>
    <canvas id="graficaInstituciones"></canvas>
</div>

<script>
var ctx = document.getElementById('graficaInstituciones').getContext('2d');
var gradient = ctx.createLinearGradient(0, 0, 0, 250);
gradient.addColorStop(0, 'rgba(105,28,50,0.9)');
gradient.addColorStop(1, 'rgba(188,149,92,0.9)');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= $institucionesLabels ?>,
        datasets: [{
            label: 'Número de Proyectos',
            data: <?= $institucionesCounts ?>,
            backgroundColor: gradient,
            borderRadius: 6,
            borderWidth: 1,
            borderColor: '#333',
            hoverBackgroundColor: 'rgba(188,149,92,1)'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: { duration: 2000, easing: 'easeOutElastic' },
        plugins: {
            legend: { labels: { color: '#333', font: { size: 11, weight: 'bold' } } },
            tooltip: {
                backgroundColor: '#691c32',
                titleColor: '#fff',
                bodyColor: '#fff',
                callbacks: {
                    label: function(context) {
                        return context.label + ': ' + context.raw + ' proyectos';
                    }
                }
            }
        },
        scales: {
            x: { ticks: { autoSkip: false, maxRotation: 45, color: '#333', font: { size: 12 } } },
            y: { beginAtZero: true, ticks: { color: '#333', font: { size: 12 } } }
        }
    }
});
</script>

</body>
</html>
