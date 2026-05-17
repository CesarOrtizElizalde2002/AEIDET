<?php
// Inicia sesión al inicio
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🚫 Evitar que el navegador guarde la página en caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// ✅ Verificar que el admin haya iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

// 🧩 Ahora sí puedes incluir encabezado y conexión
include_once("../../VISTA/encabezados/encabezado_pie_alumnos.php");
require_once('../../MODELO/conexion.php');

// Consulta para obtener todos los proyectos asignados al usuario
$totalProyectosQuery = "SELECT COUNT(DISTINCT id_proyecto) AS total FROM participante_proyectos WHERE id_usuario = ?";
$stmtTotalProyectos = $conexion->prepare($totalProyectosQuery);
$stmtTotalProyectos->bind_param("i", $id_usuario);
$stmtTotalProyectos->execute();
$totalProyectosResult = $stmtTotalProyectos->get_result()->fetch_assoc();
$stmtTotalProyectos->close();

// Consulta para contar alumnos en proyectos
$alumnosProyectoQuery = "
    SELECT COUNT(DISTINCT id_usuario) AS total_alumnos
    FROM participante_proyectos
    WHERE tipo_asignacion = ''
      AND id_proyecto IN (
            SELECT id_proyecto
            FROM participante_proyectos
            WHERE id_usuario = ?
      )
      AND id_usuario <> ?
";

$stmtAlumnosProyecto = $conexion->prepare($alumnosProyectoQuery);
$stmtAlumnosProyecto->bind_param("ii", $id_usuario, $id_usuario);
$stmtAlumnosProyecto->execute();
$alumnosProyectoResult = $stmtAlumnosProyecto->get_result()->fetch_assoc();
$stmtAlumnosProyecto->close();


// Consulta para contar asesores en proyectos
$asesoresProyectoQuery = "
    SELECT COUNT(DISTINCT id_usuario) AS total_asesores
    FROM participante_proyectos
    WHERE tipo_asignacion IN ('METODOLOGICO', 'TECNICO')
      AND id_proyecto IN (
            SELECT id_proyecto
            FROM participante_proyectos
            WHERE id_usuario = ?
      )
";

$stmtAsesoresProyecto = $conexion->prepare($asesoresProyectoQuery);
$stmtAsesoresProyecto->bind_param("i", $id_usuario);
$stmtAsesoresProyecto->execute();
$asesoresProyectoResult = $stmtAsesoresProyecto->get_result()->fetch_assoc();
$stmtAsesoresProyecto->close();


// Consulta para obtener el total de bloques en la tabla bloques_proyectos
$totalBloquesQuery = "SELECT COUNT(*) AS total_bloques FROM bloques";
$stmtTotalBloques = $conexion->prepare($totalBloquesQuery);
$stmtTotalBloques->execute();
$totalBloquesResult = $stmtTotalBloques->get_result()->fetch_assoc();
$stmtTotalBloques->close();

// Consulta para obtener el total de actividades en el proyecto
$totalActividadesQuery = "SELECT COUNT(*) AS total_actividades FROM actividades_proyectos WHERE id_proyecto = (SELECT id_proyecto FROM participante_proyectos WHERE id_usuario = ? LIMIT 1)";
$stmtTotalActividades = $conexion->prepare($totalActividadesQuery);
$stmtTotalActividades->bind_param("i", $id_usuario);
$stmtTotalActividades->execute();
$totalActividadesResult = $stmtTotalActividades->get_result()->fetch_assoc();
$stmtTotalActividades->close();

// Consulta para obtener el total de calificaciones en el proyecto
$totalCalificacionesQuery = "SELECT COUNT(*) AS total_calificaciones FROM calificacion_proyecto WHERE id_proyecto = (SELECT id_proyecto FROM participante_proyectos WHERE id_usuario = ? LIMIT 1)";
$stmtTotalCalificaciones = $conexion->prepare($totalCalificacionesQuery);
$stmtTotalCalificaciones->bind_param("i", $id_usuario);
$stmtTotalCalificaciones->execute();
$totalCalificacionesResult = $stmtTotalCalificaciones->get_result()->fetch_assoc();
$stmtTotalCalificaciones->close();

// Consulta para obtener bloques y sus calificaciones
$bloquesCalificacionesQuery = "
SELECT b.nombre_bloque, c.calificacion
FROM bloques AS b
INNER JOIN calificacion_proyecto AS c 
    ON b.id_bloque = c.id_bloque
WHERE c.id_proyecto = (
    SELECT id_proyecto 
    FROM participante_proyectos 
    WHERE id_usuario = ?
    LIMIT 1
)
ORDER BY b.orden
";

$stmtBloquesCalificaciones = $conexion->prepare($bloquesCalificacionesQuery);
$stmtBloquesCalificaciones->bind_param("i", $id_usuario);
$stmtBloquesCalificaciones->execute();
$bloquesCalificacionesResult = $stmtBloquesCalificaciones->get_result();

$bloques = [];
$calificaciones = [];

while ($row = $bloquesCalificacionesResult->fetch_assoc()) {
    $bloques[] = $row['nombre_bloque'];
    $calificaciones[] = $row['calificacion'];
}


$bloques = json_encode($bloques);
$calificaciones = json_encode($calificaciones);

$stmtBloquesCalificaciones->close();

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard alumno</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/milligram/1.4.1/milligram.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../ESTILO/layout_global.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .bg-primary { background-color: #691c32 !important; color:white;}
        .bg-info { background-color: #691c32 !important; color:white;}
        .bg-success { background-color: #691c32 !important; color:white;}
        .bg-warning { background-color: #691c32 !important; color:white;}
        .bg-purple { background-color: #691c32 !important; color:white;}
        .bg-danger { background-color: #691c32 !important; color:white;}
        .card { border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin-bottom:20px; }
        .card-header { font-weight: bold; font-size: 1.2em; display: flex; align-items: center; gap: 8px; justify-content: center; }
        .card-title { font-size: 1.5em; }
        h1 { font-size: 3em; color: #bc955c; text-align: center; margin-top: 50px; }
        canvas { max-width: 90%; height: 400px !important; margin: auto; display:block; }
    </style>
</head>
<body>
<div class="container">
    <h1>Bienvenido  <?= htmlspecialchars($infoUsuario["nombre"]) ?></h1>

    <div class="row">
    <div class="col-md-4">
        <div class="card bg-primary mb-3">
            <div class="card-header"><i class="fas fa-project-diagram"></i> Total de Proyectos</div>
            <div class="card-body">
                <h5 class="card-title"><?= $totalProyectosResult['total'] ?> Proyectos</h5>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-info mb-3">
            <div class="card-header"><i class="fas fa-users"></i> Alumnos en el Proyecto</div>
            <div class="card-body">
                <h5 class="card-title"><?= $alumnosProyectoResult['total_alumnos'] ?> Alumnos</h5>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success mb-3">
            <div class="card-header"><i class="fas fa-chalkboard-teacher"></i> Asesores en el Proyecto</div>
            <div class="card-body">
                <h5 class="card-title"><?= $asesoresProyectoResult['total_asesores'] ?> Asesores</h5>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card bg-warning mb-3">
            <div class="card-header"><i class="fas fa-tasks"></i> Total de Actividades</div>
            <div class="card-body">
                <h5 class="card-title"><?= $totalBloquesResult['total_bloques'] ?> Actividades</h5>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-purple mb-3">
            <div class="card-header"><i class="fas fa-file-alt"></i> Actividades Entregadas</div>
            <div class="card-body">
                <h5 class="card-title"><?= $totalActividadesResult['total_actividades'] ?> Actividades</h5>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-danger mb-3">
            <div class="card-header"><i class="fas fa-star"></i> Actividades Calificadas</div>
            <div class="card-body">
                <h5 class="card-title"><?= $totalCalificacionesResult['total_calificaciones'] ?> Calificaciones</h5>
            </div>
        </div>
    </div>
</div>

    <div class="row">
        <div class="col-md-12">
            <canvas id="bloquesCalificacionesChart"></canvas>
        </div>
    </div>
</div>

<script>
var ctx = document.getElementById('bloquesCalificacionesChart').getContext('2d');
var chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= $bloques ?>,
        datasets: [{
            label: 'Calificación por Bloque',
            data: <?= $calificaciones ?>,
            backgroundColor: 'rgba(75, 192, 192, 0.5)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
        }]
    },
    options: { scales: { y: { beginAtZero: true } } }
});
</script>
</body>
</html>