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

$id_usuario = $_SESSION['id_usuario'];

include_once("../../VISTA/encabezados/encabezado_pie_profesor.php");
require_once('../../MODELO/conexion.php');

// Totales
$totalProyectosQuery = "SELECT COUNT(DISTINCT id_proyecto) AS total FROM participante_proyectos WHERE id_usuario = ?";
$stmtTotalProyectos = $conexion->prepare($totalProyectosQuery);
$stmtTotalProyectos->bind_param("i", $id_usuario);
$stmtTotalProyectos->execute();
$totalProyectosResult = $stmtTotalProyectos->get_result()->fetch_assoc();
$stmtTotalProyectos->close();

$asesorQuery = "SELECT COUNT(DISTINCT id_proyecto) AS total_asesor FROM participante_proyectos WHERE id_usuario = ? AND tipo_asignacion IN ('METODOLOGICO','TECNICO')";
$stmtAsesor = $conexion->prepare($asesorQuery);
$stmtAsesor->bind_param("i", $id_usuario);
$stmtAsesor->execute();
$asesorResult = $stmtAsesor->get_result()->fetch_assoc();
$stmtAsesor->close();

$docenteQuery = "SELECT COUNT(DISTINCT id_proyecto) AS total_docente FROM participante_proyectos WHERE id_usuario = ? AND tipo_asignacion='AUTOR'";
$stmtDocente = $conexion->prepare($docenteQuery);
$stmtDocente->bind_param("i", $id_usuario);
$stmtDocente->execute();
$docenteResult = $stmtDocente->get_result()->fetch_assoc();
$stmtDocente->close();

// 🔹 Datos para gráfica por modalidad
$modalidadDataQuery = "
    SELECT modalidad, COUNT(*) as count 
    FROM proyectos 
    INNER JOIN participante_proyectos ON proyectos.id_proyecto = participante_proyectos.id_proyecto 
    WHERE participante_proyectos.id_usuario = ?
    GROUP BY modalidad
";
$stmtModalidadData = $conexion->prepare($modalidadDataQuery);
$stmtModalidadData->bind_param("i", $id_usuario);
$stmtModalidadData->execute();
$modalidadDataResult = $stmtModalidadData->get_result();

$labels = [];
$data = [];
while ($row = $modalidadDataResult->fetch_assoc()) {
    $labels[] = $row['modalidad'];
    $data[] = $row['count'];
}
$labels = json_encode($labels);
$data = json_encode($data);

$stmtModalidadData->close();
$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard Docente</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    body { background-color:#f8f9fa; font-family:'Montserrat',sans-serif; }
    h1 { text-align:center; color:#bc955c; margin-top:100px; font-size:32px; }
    .cards-container { display:grid; grid-template-columns:repeat(3,minmax(240px,1fr)); gap:15px; justify-items:center; width:100%; max-width:1000px; margin:40px auto; }
    .card { width:240px; height:90px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1); color:white; display:flex; flex-direction:column; justify-content:center; text-align:center; background-color:#691c32; }
    .chart-container { width:100%; max-width:800px; margin:60px auto; }
    canvas { width:100% !important; height:320px !important; }
</style>
</head>
<body>

<h1>Bienvenido <?= htmlspecialchars($infoUsuario["nombre"]) ?></h1>

<!-- Tarjetas -->
<div class="cards-container">
    <div class="card"><h4>Total de Proyectos</h4><p><?= $totalProyectosResult['total'] ?> Proyectos</p></div>
    <div class="card"><h4>Proyectos como Docente</h4><p><?= $docenteResult['total_docente'] ?> Proyectos</p></div>
    <div class="card"><h4>Proyectos como Asesor</h4><p><?= $asesorResult['total_asesor'] ?> Proyectos</p></div>
</div>

<!-- Gráfica principal -->
<div class="chart-container">
    <h3 style="text-align:center; color:#691c32; font-size:22px; margin-bottom:10px;">
        Distribución de Proyectos por Modalidad
    </h3>
    <canvas id="modalidadChart"></canvas>
</div>

<script>
var ctx = document.getElementById('modalidadChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= $labels ?>,
        datasets: [{
            label: 'Número de Proyectos',
            data: <?= $data ?>,
            backgroundColor: ['#bc955c','#691c32','#ffc107','#dc3545','#6c757d'],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true } }
    }
});
</script>

</body>
</html>
