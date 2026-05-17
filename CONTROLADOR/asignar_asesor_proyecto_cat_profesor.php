<?php
require_once '../MODELO/asignar_asesor_cat_profesor.php';

if (isset($_GET['id']) && isset($_GET['id_proyecto'])) {
    $id_usuario = $_GET['id'];
    $id_proyecto = $_GET['id_proyecto'];
    $tipo_asignacion = 'ASESOR';

    // Conexión a la base de datos
    include '../MODELO/conexion.php';

    // Verificar si el asesor ya está asignado al proyecto
    if (asesorYaAsignado($id_usuario, $id_proyecto, $conexion)) {
        header('Location: ../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=' . $id_proyecto . '&error=asesor_ya_asignado');
        exit;
    }

    // Verificar si el proyecto ya tiene dos asesores asignados
    $total_asesores = contarAsesoresAsignados($id_proyecto);
    if ($total_asesores >= 2) {
        header('Location: ../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=' . $id_proyecto . '&error=asesores_maximos_alcanzados');
        exit;
    }

    // Verificar si el asesor ya está asignado a 3 proyectos
    $proyectos_asignados = contarProyectosAsignadosAlAsesor($id_usuario);
    if ($proyectos_asignados >= 3) {
        header('Location: ../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=' . $id_proyecto . '&error=asesor_max_proyectos_alcanzados');
        exit;
    }

    // Realizar la asignación del asesor al proyecto
    if (asignarAsesorAProyecto($id_usuario, $id_proyecto, $tipo_asignacion)) {
        header('Location: ../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=' . $id_proyecto . '&mensaje=asesor_asignado');
        exit;
    } else {
        header('Location: ../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=' . $id_proyecto . '&error=error_asignacion');
        exit;
    }
}
?>
