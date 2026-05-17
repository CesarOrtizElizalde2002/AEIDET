<?php
ob_start();
require_once '../MODELO/asignar_alumno_proyecto.php';

if (isset($_GET['id']) && isset($_GET['id_proyecto'])) {
    $id_usuario = $_GET['id'];
    $id_proyecto = $_GET['id_proyecto'];
    $tipo_asignacion = 'ALUMNO';

    $total_alumnos = contarAlumnosAsignados($id_proyecto);

    if ($total_alumnos >= 4) {
        header('Location: ../VISTA/asignar_alumno_proyecto.php?id_proyecto=' . $id_proyecto . '&error=alumnos_maximos_alcanzados');
        exit;
    }

    if (verificarAlumnoAsignado($id_usuario)) {
        header('Location: ../VISTA/asignar_alumno_proyecto.php?id_proyecto=' . $id_proyecto . '&error=alumno_ya_asignado');
        exit;
    }

    if (asignarAlumnosAProyecto($id_usuario, $id_proyecto, $tipo_asignacion)) {
        header('Location: ../VISTA/asignar_alumno_proyecto.php?id_proyecto=' . $id_proyecto . '&mensaje=alumno_asignado');
        exit;
    } else {
        header('Location: ../VISTA/asignar_alumno_proyecto.php?id_proyecto=' . $id_proyecto . '&error=error_asignacion');
        exit;
    }
}
ob_end_flush();
?>