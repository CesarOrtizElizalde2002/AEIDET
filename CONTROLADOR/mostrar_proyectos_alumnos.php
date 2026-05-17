<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

function obtenerProyectosPorIdUsuario($id_usuario) {
    global $conexion;

    $proyectos = [];

    $query = "SELECT 
                p.*,
                i.nombre_Insti AS institucion
            FROM proyectos p
            INNER JOIN instituciones i ON p.id_institucion = i.cct
            INNER JOIN participante_proyectos pp ON pp.id_proyecto = p.id_proyecto
            WHERE pp.id_usuario = ?
              AND p.categoria = 'ALUMNO'
              AND p.fecha_termino IS NULL";

    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    while ($fila = $resultado->fetch_assoc()) {
        
        $idProyecto = $fila['id_proyecto'];
        $fila['alumnos'] = []; // Inicializar arreglo

        // Obtener alumnos del proyecto
        $sqlAlumnos = "SELECT nombre, apellido_paterno, apellido_materno
                       FROM usuarios
                       INNER JOIN participante_proyectos 
                             ON usuarios.id = participante_proyectos.id_usuario
                       WHERE participante_proyectos.id_proyecto = ?
                         AND usuarios.id_rol = 3";

        $stmt2 = $conexion->prepare($sqlAlumnos);
        $stmt2->bind_param("i", $idProyecto);
        $stmt2->execute();
        $rsAlumnos = $stmt2->get_result();

        while ($alumno = $rsAlumnos->fetch_assoc()) {
            $fila['alumnos'][] = $alumno;
        }

        $proyectos[] = $fila;
    }

    return $proyectos;
}
?>
