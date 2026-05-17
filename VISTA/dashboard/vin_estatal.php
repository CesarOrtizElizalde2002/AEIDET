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

include_once("../../VISTA/encabezados/encabezado_pie_vin_estatal.php");
require_once('../../MODELO/conexion.php');

// --- Consultas globales ---
$totalProyectosResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(id_proyecto) AS total FROM proyectos"));
$finalizadosResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(id_proyecto) AS total_finalizados FROM proyectos WHERE fecha_termino IS NOT NULL"));
$sinfinalizadosResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(id_proyecto) AS total_sinfinalizados FROM proyectos WHERE fecha_termino IS NULL"));
$usuariosTotalesResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS total_usuarios FROM usuarios"));
$institucionesActivasResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS activas FROM instituciones WHERE estado = 'activa'"));
$institucionesInactivasResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS inactivas FROM instituciones WHERE estado = 'inactiva'"));

// 🔹 Proyectos Estatal vs Nacional
$idEstado = $_SESSION['id_estado']; // Estado actual del vinculador
$estatalQuery = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS total_estatal FROM proyectos WHERE estado = '$idEstado'"));
$estatalCount = $estatalQuery['total_estatal'];
$nacionalCount = $totalProyectosResult['total'];

$labelsComparacion = json_encode(["Estatal", "Nacional"]);
$dataComparacion = json_encode([$estatalCount, $nacionalCount]);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard Vinculador Estatal</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { background-color: #f8f9fa; font-family: 'Montserrat', sans-serif; font-size: 15px; }
h1 { text-align: center; color: #bc955c; font-size: 36px; margin-top: 100px; }
.cards-container { display: grid; grid-template-columns: repeat(3, minmax(240px, 1fr)); gap: 15px; justify-items: center; width: 100%; max-width: 1000px; margin: 40px auto; }
.card { width: 240px; height: 90px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); color: white; display: flex; flex-direction: column; justify-content: center; text-decoration: none; background-color: #691c32; }
.chart-container { width: 100%; max-width: 800px; margin: 60px auto; }
canvas { width: 100% !important; height: 280px !important; }
</style>
</head>
<body>

<h1>Bienvenido <?= htmlspecialchars($infoUsuario["nombre"]) ?></h1>

<!-- Tarjetas -->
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
        Comparación de Proyectos: Estatal vs Nacional
    </h3>
    <canvas id="graficaComparacion"></canvas>
</div>

<script>
var ctx = document.getElementById('graficaComparacion').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= $labelsComparacion ?>,
        datasets: [{
            label: 'Número de Proyectos',
            data: <?= $dataComparacion ?>,
            backgroundColor: ['#bc955c','#691c32'],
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
