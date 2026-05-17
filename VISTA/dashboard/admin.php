<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}

$idInstitucion = $_SESSION['id_institucion'];

include_once("../../VISTA/encabezados/encabezado_pie_admin_local.php");
require_once('../../MODELO/conexion.php');

// --- Consultas ---
$totalProyectosResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(id_proyecto) AS total FROM proyectos WHERE id_institucion = '$idInstitucion'"));
$sinfinalizadosResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(id_proyecto) AS total_sinfinalizados FROM proyectos WHERE fecha_termino IS NULL AND id_institucion = '$idInstitucion'"));
$finalizadosResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(id_proyecto) AS total_finalizados FROM proyectos WHERE fecha_termino IS NOT NULL AND id_institucion = '$idInstitucion'"));
$totalAlumnosResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS total_alumnos FROM usuarios WHERE id_rol = 3 AND id_institucion = '$idInstitucion'"));
$totalProfesoresResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS total_profesores FROM usuarios WHERE id_rol = 2 AND id_institucion = '$idInstitucion'"));
$totalAlumnosProyectoResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS total_alumnos FROM proyectos WHERE id_institucion = '$idInstitucion' AND categoria = 'ALUMNO' AND fecha_termino IS NULL"));
$totalDocentesResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS total_docentes FROM proyectos WHERE id_institucion = '$idInstitucion' AND categoria = 'PROFESOR' AND fecha_termino IS NULL"));
$totalAsesoresResult = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(DISTINCT pp.id_usuario) AS total_asesores FROM participante_proyectos pp JOIN proyectos p ON p.id_proyecto = pp.id_proyecto WHERE pp.tipo_asignacion IN ('METODOLOGICO','TECNICO') AND p.id_institucion = '$idInstitucion' AND p.fecha_termino IS NULL"));

// Variables para la gráfica
$totalProyectos = $totalProyectosResult['total'];
$finalizados = $finalizadosResult['total_finalizados'];
$enCurso = $sinfinalizadosResult['total_sinfinalizados'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Administrador Local</title>
    <link rel="stylesheet" href=".../ESTILO/layout_global.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        h1 { text-align: center; color: #bc955c; }
        main { flex: 1; padding: 20px; padding-top: 20px; } /* espacio mínimo debajo del header */
        .cards-container {
            display: grid;
            grid-template-columns: repeat(3, minmax(240px, 1fr));
            gap: 15px;
            justify-items: center;
            max-width: 1000px;
            margin: 0 auto 25px auto;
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
            transition: transform 0.2s;
            text-align: center;
        }
        .card:hover { transform: translateY(-3px); }
        .bg-primary, .bg-success, .bg-warning, .bg-info, .bg-secondary, .bg-dark { background-color: #691c32 !important; }
        .chart-container { max-width: 600px; margin: 40px auto; }
    </style>
</head>
<body>
<main>
    <h1>Bienvenido <?= htmlspecialchars($_SESSION['usuario']) ?></h1>

    <div class="cards-container">
        <div class="card bg-primary"><h4><i class="fas fa-project-diagram"></i> Total de Proyectos</h4><p><?= $totalProyectos ?> Proyectos</p></div>
        <div class="card bg-success"><h4><i class="fas fa-flag-checkered"></i> Proyectos Finalizados</h4><p><?= $finalizados ?> Proyectos</p></div>
        <div class="card bg-warning"><h4><i class="fas fa-hourglass-half"></i> Proyectos en Curso</h4><p><?= $enCurso ?> Proyectos</p></div>
        <div class="card bg-info"><h4><i class="fas fa-user-graduate"></i> Total de Alumnos</h4><p><?= $totalAlumnosResult['total_alumnos'] ?> Alumnos</p></div>
        <div class="card bg-secondary"><h4><i class="fas fa-chalkboard-teacher"></i> Total de Profesores</h4><p><?= $totalProfesoresResult['total_profesores'] ?> Profesores</p></div>
        <div class="card bg-primary"><h4><i class="fas fa-user"></i> Proyectos de Alumnos</h4><p><?= $totalAlumnosProyectoResult['total_alumnos'] ?> Proyectos</p></div>
        <div class="card bg-secondary"><h4><i class="fas fa-user-tie"></i> Proyectos de Docentes</h4><p><?= $totalDocentesResult['total_docentes'] ?> Proyectos</p></div>
        <div class="card bg-warning"><h4><i class="fas fa-user-check"></i> Total de Asesores</h4><p><?= $totalAsesoresResult['total_asesores'] ?> Asesores</p></div>
    </div>

    <!-- Gráfica -->
    <div class="chart-container">
        <canvas id="proyectosChart"></canvas>
    </div>
</main>

<footer>
    <script src="https://framework-gb.cdn.gob.mx/gobmx.js"></script>
</footer>

<script>
    const ctx = document.getElementById('proyectosChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Total', 'Finalizados', 'En Curso'],
            datasets: [{
                label: 'Cantidad de Proyectos',
                data: [<?= $totalProyectos ?>, <?= $finalizados ?>, <?= $enCurso ?>],
                backgroundColor: ['#691c32', '#bc955c', '#007bff']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: { display: true, text: 'Distribución de Proyectos' }
            }
        }
    });
</script>
</body>
</html>
