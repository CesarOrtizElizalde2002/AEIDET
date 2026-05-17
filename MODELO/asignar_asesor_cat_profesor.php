<?php

include '../MODELO/conexion.php';

function obtenerAsesores($id_proyecto, $search = '') {
    global $conexion;

    $search = mysqli_real_escape_string($conexion, $search);
    $searchQuery = '';
    if ($search !== '') {
        $searchQuery = "AND (CONCAT(u.nombre, ' ', u.apellido_paterno, ' ', u.apellido_materno) LIKE '%$search%'
                         OR u.nombre LIKE '%$search%'
                         OR u.apellido_paterno LIKE '%$search%'
                         OR u.apellido_materno LIKE '%$search%')";
    }

    $sql = "SELECT u.id, u.nombre, u.apellido_paterno, u.apellido_materno, u.usuario,
            GROUP_CONCAT(IF(pp.id_proyecto IS NOT NULL AND pp.tipo_asignacion = 'ASESOR', '✔', '')) as asignado
            FROM usuarios u
            LEFT JOIN participante_proyectos pp ON u.id = pp.id_usuario AND pp.tipo_asignacion = 'ASESOR'
            WHERE u.id_rol = 2
            AND u.id NOT IN (
                SELECT id_usuario FROM participante_proyectos
                WHERE id_proyecto = ? AND tipo_asignacion = 'DOCENTE'
            )
            $searchQuery
            GROUP BY u.id";

    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_proyecto);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    $asesores = [];
    if ($resultado) {
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $asesores[] = $fila;
        }
    }

    mysqli_stmt_close($stmt);

    return $asesores;
}


function contarAsesoresAsignados($id_proyecto) {
    global $conexion;
    $id_rol_asesor = 2;

    $sql = "SELECT COUNT(*) as total FROM participante_proyectos pp
            JOIN usuarios u ON pp.id_usuario = u.id
            WHERE pp.id_proyecto = ? AND u.id_rol = ? AND pp.tipo_asignacion = 'ASESOR'";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id_proyecto, $id_rol_asesor);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $total);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    return $total;
}

function verificarAsesorAsignado($id_proyecto, $id_usuario) {
    global $conexion;
    $sql = "SELECT COUNT(*) FROM participante_proyectos WHERE id_usuario = ? AND id_proyecto = ? AND tipo_asignacion = 'ASESOR'";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id_usuario, $id_proyecto);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $count > 0;
}

function asignarAsesorAProyecto($id_usuario, $id_proyecto, $tipo_asignacion) {
    global $conexion;
    $sql = "INSERT INTO participante_proyectos (id_usuario, id_proyecto, fecha, tipo_asignacion) VALUES (?, ?, NOW(), ?)";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "iis", $id_usuario, $id_proyecto, $tipo_asignacion);
    $ejecutado = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ejecutado;
}

function contarProyectosAsignadosAlAsesor($id_usuario) {
    global $conexion;

    $sql = "SELECT COUNT(DISTINCT id_proyecto) as total FROM participante_proyectos
            WHERE id_usuario = ? AND tipo_asignacion = 'ASESOR'";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_usuario);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $total);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    return $total;
}



function asesorYaAsignado($id_usuario, $id_proyecto, $conexion) {
    $sql = "SELECT COUNT(*) FROM participante_proyectos WHERE id_usuario = ? AND id_proyecto = ? AND tipo_asignacion = 'ASESOR'";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id_usuario, $id_proyecto);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $count > 0;
}

?>
