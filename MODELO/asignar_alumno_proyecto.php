<?php
// Incluye el archivo de conexión
include '../MODELO/conexion.php'; // Ajusta la ruta según tu estructura

/**
 * Obtiene todos los alumnos y marca si están asignados a un proyecto
 */
function obtenerAlumnosAsignados($id_proyecto) {
    global $conexion;

    $sql = "SELECT u.id, u.nombre, u.apellido_paterno, u.apellido_materno, u.usuario,
                   IF(pp.id_proyecto IS NOT NULL, '✔', '') as asignado
            FROM usuarios u
            LEFT JOIN participante_proyectos pp ON u.id = pp.id_usuario AND pp.id_proyecto = ?
            WHERE u.id_rol = 3
            GROUP BY u.id";

    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_proyecto);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    $alumnos = [];
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $alumnos[] = $fila;
    }
    mysqli_stmt_close($stmt);

    return $alumnos;
}

/**
 * Verifica si un alumno ya está asignado a algún proyecto
 */
function verificarAlumnoAsignado($id_usuario) {
    global $conexion;
    $sql = "SELECT COUNT(*) as total FROM participante_proyectos WHERE id_usuario = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_usuario);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $total);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    return $total > 0;
}

/**
 * Cuenta cuántos alumnos están asignados a un proyecto
 */
function contarAlumnosAsignados($id_proyecto) {
    global $conexion;
    $id_rol_alumno = 3; // rol de alumno

    $sql = "SELECT COUNT(*) as total 
            FROM participante_proyectos pp
            JOIN usuarios u ON pp.id_usuario = u.id
            WHERE pp.id_proyecto = ? AND u.id_rol = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id_proyecto, $id_rol_alumno);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $total);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    return $total;
}

/**
 * Verifica si un proyecto aún puede recibir alumnos (máximo 4)
 */
function verificarAlumnosAsignado($id_proyecto) {
    $total = contarAlumnosAsignados($id_proyecto);
    return $total < 4;
}

/**
 * Asigna un alumno a un proyecto con validaciones
 */
function asignarAlumnosAProyecto($id_usuario, $id_proyecto, $tipo_asignacion) {
    global $conexion;

    // Verifica si el alumno ya está en otro proyecto
    if (verificarAlumnoAsignado($id_usuario)) {
        echo "⚠️ No se puede asignar: el alumno ya está asignado a otro proyecto.";
        return false;
    }

    // Verifica si el proyecto ya tiene 4 alumnos
    if (contarAlumnosAsignados($id_proyecto) >= 4) {
        echo "⚠️ No se puede asignar: este proyecto ya tiene el máximo de 4 alumnos.";
        return false;
    }

    // Insertar si pasa las validaciones
    $fecha_actual = date('Y-m-d');
    $sql = "INSERT INTO participante_proyectos 
            (id_usuario, id_proyecto, fecha, tipo_asignacion) 
            VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "iiss", $id_usuario, $id_proyecto, $fecha_actual, $tipo_asignacion);

    if (mysqli_stmt_execute($stmt)) {
        echo "✅ Alumno asignado correctamente.";
        mysqli_stmt_close($stmt);
        return true;
    } else {
        echo "❌ Error al asignar alumno: " . mysqli_error($conexion);
        mysqli_stmt_close($stmt);
        return false;
    }
}
?>