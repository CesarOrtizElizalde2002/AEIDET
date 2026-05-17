<?php
require_once '../MODELO/asignar_docente_proyecto.php'; // Asegura que la ruta sea correcta

// Lógica para asignar un docente a un proyecto
if (isset($_GET['id']) && isset($_GET['id_proyecto'])) {
    $id_usuario = $_GET['id'];
    $id_proyecto = $_GET['id_proyecto'];
    $tipo_asignacion = 'DOCENTE';

    // Verificar si ya hay 4 docentes asignados
    $total_docentes = contarDocentesAsignados($id_proyecto);
    if ($total_docentes >= 4) {
        header('Location: ../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=' . $id_proyecto . '&error=docentes_maximos_alcanzados');
        exit;
    }

    // Verificar si el usuario ya está asignado como asesor en el proyecto
    if (asesorYaAsignado($id_usuario, $id_proyecto, $conexion)) {
        header('Location: ../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=' . $id_proyecto . '&error=asesor_ya_asignado');
        exit;
    }

    // Verificar si el docente ya está asignado a este proyecto
    if (verificarDocenteAsignado($id_usuario, $id_proyecto)) {
        header('Location: ../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=' . $id_proyecto . '&error=docente_ya_asignado');
        exit;
    }

        // Verificar si el docente ya está asignado a algún proyecto
    if (verificarDocenteAsignadoEnOtroProyecto($id_usuario)) {
        header('Location: ../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=' . $id_proyecto . '&error=docente_ya_asignado');
        exit;
    }


    // Intentar asignar el docente al proyecto
    if (asignarDocentesAProyecto($id_usuario, $id_proyecto, $tipo_asignacion)) {
        header('Location: ../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=' . $id_proyecto . '&mensaje=docente_asignado');
        exit;
    } else {
        header('Location: ../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=' . $id_proyecto . '&error=error_asignacion');
        exit;
    }
}
?>
