<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../../index.php");
    exit();
}

include_once("../encabezados/encabezado_pie_profesor.php"); 
require_once '../../CONTROLADOR/mostrar_proyectos_profesores.php';

$id_usuario = $_SESSION['id_usuario'];
$proyectos = obtenerProyectosPorIdUsuario($id_usuario);

// Filtrar solo proyectos de alumnos
$proyectosAlumnos = array_filter($proyectos, function($p) {
    return $p['categoria'] === 'ALUMNO';
});
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyectos de Alumnos</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_mostrar_proyectos_asesor.css">
    <style>
        body { margin:0; padding:0; background:#f8f9fa; font-family:'Montserrat', sans-serif; }
        h2 { text-align:center; color:#691c32; margin-top:140px; font-size:28px; } /* margen superior más amplio */
        .contenedor-proyectos { display:flex; flex-wrap:wrap; justify-content:center; gap:20px; margin:40px auto; max-width:1200px; }
        .proyecto { width:320px; border:1px solid #ddd; border-radius:8px; box-shadow:0 4px 8px rgba(0,0,0,0.1); overflow:hidden; background:#fff; }
        .imagen-proyecto img { width:100%; height:180px; object-fit:cover; }
        .detalle-proyecto { padding:15px; font-size:14px; }
        .detalle-proyecto strong { color:#691c32; }
        .btn-pequeno { display:inline-block; margin-top:10px; padding:6px 12px; font-size:13px; border-radius:4px; text-decoration:none; background:#691c32; color:#fff; }
        .btn-pequeno:hover { background:#bc955c; }
    </style>
</head>
<body>

<h2>Proyectos de Alumnos para Asesorar</h2>

<div class="contenedor-proyectos">
    <?php if (count($proyectosAlumnos) > 0): ?>
        <?php foreach ($proyectosAlumnos as $proyecto): 
            $srcImagen = !empty($proyecto['imagen']) 
                ? "data:image/jpg;base64," . base64_encode($proyecto['imagen']) 
                : '../../IMAGENES/prueba_1.png';
        ?>
        <div class="proyecto">
            <div class="imagen-proyecto">
                <img src="<?= $srcImagen ?>">
            </div>
            <div class="detalle-proyecto">
                <strong>Nombre del Proyecto:</strong>
                <div><?= htmlspecialchars($proyecto['nombre_proyecto']) ?></div><br>

                <strong>Tipo de Asesor:</strong>
                <div><?= htmlspecialchars($proyecto['tipo_asignacion']) ?></div><br>

                <strong>Modalidad:</strong>
                <div><?= htmlspecialchars($proyecto['modalidad']) ?></div><br>

                <strong>Línea de Investigación:</strong>
                <div><?= htmlspecialchars($proyecto['linea_investigacion']) ?></div><br>

                <strong>Descripción:</strong>
                <div><?= htmlspecialchars($proyecto['descripcion_proyecto']) ?></div><br>

                <?php if (!empty($proyecto['docentes'])): ?>
                    <strong>Docente(s):</strong>
                    <div>
                        <?php foreach ($proyecto['docentes'] as $docente): ?>
                            <?= htmlspecialchars($docente['nombre']." ".$docente['apellido_paterno']." ".$docente['apellido_materno']) ?><br>
                        <?php endforeach; ?>
                    </div><br>
                <?php endif; ?>

                <?php if (!empty($proyecto['alumnos'])): ?>
                    <strong>Alumno(s):</strong>
                    <div>
                        <?php foreach ($proyecto['alumnos'] as $alumno): ?>
                            <?= htmlspecialchars($alumno['nombre']." ".$alumno['apellido_paterno']." ".$alumno['apellido_materno']) ?><br>
                        <?php endforeach; ?>
                    </div><br>
                <?php endif; ?>

                <a href="../avance_del_proyecto.php?id_proyecto=<?= $proyecto['id_proyecto'] ?>" class="btn-pequeno">Avance del Proyecto</a>
                <a href="../asignar_alumno_proyecto.php?id_proyecto=<?= $proyecto['id_proyecto'] ?>" class="btn-pequeno">Asignar Alumnos</a>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div>No se encontraron proyectos de alumnos para asesorar.</div>
    <?php endif; ?>
</div>

</body>
</html>
