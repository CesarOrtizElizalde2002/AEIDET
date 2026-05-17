<?php
// Incluye el archivo de conexión solo una vez
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

function obtenerProyectoPorId($idProyecto) {
    global $conexion;

    // Obtener el proyecto por ID
    $sqlProyecto = "SELECT * FROM proyectos WHERE id_proyecto = $idProyecto";
    $resultadoProyecto = mysqli_query($conexion, $sqlProyecto);

    if ($resultadoProyecto && $proyecto = mysqli_fetch_assoc($resultadoProyecto)) {
        $proyecto += ['asesores' => [], 'alumnos' => []];

        // Obtener asesores para el proyecto actual
        $sqlAsesores = "SELECT usuarios.nombre, usuarios.apellido_paterno, usuarios.apellido_materno
                FROM usuarios
                JOIN historial_participantes_proyectos ON usuarios.id = historial_participantes_proyectos.id_usuario
                WHERE historial_participantes_proyectos.id_proyecto = $idProyecto 
                AND usuarios.id_rol = 2
                AND historial_participantes_proyectos.tipo_asignacion = 'ASESOR'";
        $resultadoAsesores = mysqli_query($conexion, $sqlAsesores);
        while ($asesor = mysqli_fetch_assoc($resultadoAsesores)) {
            $proyecto['asesores'][] = $asesor;
        }

        // Obtener docentes para el proyecto actual
        $sqlDocentes = "SELECT usuarios.nombre, usuarios.apellido_paterno, usuarios.apellido_materno
                       FROM usuarios
                       JOIN historial_participantes_proyectos ON usuarios.id = historial_participantes_proyectos.id_usuario
                       WHERE historial_participantes_proyectos.id_proyecto = $idProyecto AND usuarios.id_rol = 2
                       AND historial_participantes_proyectos.tipo_asignacion = 'DOCENTE'";
        $resultadoDocentes = mysqli_query($conexion, $sqlDocentes);
        while ($docente = mysqli_fetch_assoc($resultadoDocentes)) {
            $proyecto['docentes'][] = $docente;
        }

         // Obtener alumnos para el proyecto actual
        $sqlAlumnos = "SELECT usuarios.nombre, usuarios.apellido_paterno, usuarios.apellido_materno
                       FROM usuarios
                       JOIN historial_participantes_proyectos ON usuarios.id = historial_participantes_proyectos.id_usuario
                       WHERE historial_participantes_proyectos.id_proyecto = $idProyecto AND usuarios.id_rol = 3
                       AND historial_participantes_proyectos.tipo_asignacion = 'ALUMNO'";
        $resultadoAlumnos = mysqli_query($conexion, $sqlAlumnos);
        while ($alumno = mysqli_fetch_assoc($resultadoAlumnos)) {
            $proyecto['alumnos'][] = $alumno;
        }

        return $proyecto;
    }

    return null;
}
?>
