<?php
// Incluye el archivo de conexión a la base de datos aquí
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

function obtenerProyectosPorIdUsuario($id_usuario) {
    global $conexion; // Asegúrate de que $conexion esté disponible

    $proyectos = [];

    $query = "SELECT p.*, pp.id_participante, pp.tipo_asignacion FROM proyectos p
          JOIN participante_proyectos pp ON p.id_proyecto = pp.id_proyecto
          WHERE pp.id_usuario = ? 
                AND pp.estado = 'ACTIVO' 
                AND p.categoria = 'ALUMNO'
              ORDER BY p.fecha_proyecto DESC";

    $stmt = $conexion->prepare($query);

    // Vincula el parámetro de ID de usuario
    $stmt->bind_param("i", $id_usuario);

    // Ejecuta la consulta
    $stmt->execute();

    // Obtiene el resultado de la consulta
    $resultado = $stmt->get_result();

    // Recorre los resultados y construye el array de proyectos
    while ($fila = $resultado->fetch_assoc()) {
        // Obtener la imagen para el proyecto actual
        $idProyecto = $fila['id_proyecto'];
        $queryImagen = "SELECT imagen FROM proyectos WHERE id_proyecto = ?";
        $stmtImagen = $conexion->prepare($queryImagen);
        $stmtImagen->bind_param("i", $idProyecto);
        $stmtImagen->execute();
        $resultadoImagen = $stmtImagen->get_result();

        if ($resultadoImagen->num_rows > 0) {
            $imagen = $resultadoImagen->fetch_assoc()['imagen'];
            $fila['imagen'] = $imagen;
        }

        // Obtener docentes para el proyecto actual que tengan tipo_asignacion = 'DOCENTE'
        $sqlDocentes = "SELECT usuarios.nombre, usuarios.apellido_paterno, usuarios.apellido_materno
                       FROM usuarios
                       JOIN participante_proyectos ON usuarios.id = participante_proyectos.id_usuario
                       WHERE participante_proyectos.id_proyecto = ? AND usuarios.id_rol = 2 AND participante_proyectos.tipo_asignacion = 'DOCENTE'";
        $stmtDocentes = $conexion->prepare($sqlDocentes);
        $stmtDocentes->bind_param("i", $idProyecto);
        $stmtDocentes->execute();
        $resultadoDocentes = $stmtDocentes->get_result();

        while ($docente = $resultadoDocentes->fetch_assoc()) {
            $fila['docentes'][] = $docente;
        }
            


        // Obtener alumnos para el proyecto actual
        $sqlAlumnos = "SELECT usuarios.nombre, usuarios.apellido_paterno, usuarios.apellido_materno
                       FROM usuarios
                       JOIN participante_proyectos ON usuarios.id = participante_proyectos.id_usuario
                       WHERE participante_proyectos.id_proyecto = $idProyecto AND usuarios.id_rol = 3";
        $resultadoAlumnos = mysqli_query($conexion, $sqlAlumnos);

        while ($alumno = mysqli_fetch_assoc($resultadoAlumnos)) {
            $fila['alumnos'][] = $alumno;
        }

        



        // Agregar el proyecto al array
        $proyectos[] = $fila;
    }

    // Cierra el statement
    $stmt->close();

    // Devuelve el array de proyectos
    return $proyectos;
}

// Función para determinar si mostrar el botón "ASIGNAR ALUMNOS" basado en la categoría del proyecto
function mostrarBotonAsignarAlumnos($categoria) {
    // Si la categoría del proyecto es "ALUMNO", mostrar el botón
    if ($categoria === 'ALUMNO') {
        return true;
    }
    // De lo contrario, no mostrar el botón
    return false;
}
?>



