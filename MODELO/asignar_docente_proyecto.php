<?php
require_once '../MODELO/conexion.php'; // Asegura que la ruta sea correcta

function obtenerDocentesAsignados($id_proyecto, $search = '') {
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
            GROUP_CONCAT(IF(pp.id_proyecto IS NOT NULL AND pp.tipo_asignacion = 'DOCENTE', '✔', '')) as asignado
            FROM usuarios u
            LEFT JOIN participante_proyectos pp ON u.id = pp.id_usuario AND pp.tipo_asignacion = 'DOCENTE'
            WHERE u.id_rol = 2
            
            AND u.id NOT IN (
                SELECT id_usuario FROM participante_proyectos
                WHERE id_proyecto = ? AND tipo_asignacion = 'ASESOR'
            )
            $searchQuery
            GROUP BY u.id";

    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_proyecto);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    $docentes = [];
    if ($resultado) {
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $docentes[] = $fila;
        }
    }

    mysqli_stmt_close($stmt);

    return $docentes;
}
function verificarDocenteAsignado($id_usuario, $id_proyecto) {
    global $conexion;
    $sql = "SELECT COUNT(*) as total FROM participante_proyectos WHERE id_usuario = ? AND tipo_asignacion = 'DOCENTE' AND id_proyecto = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id_usuario, $id_proyecto);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $total);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    return $total > 0;
}

function contarDocentesAsignados($id_proyecto) {
    global $conexion;
    $tipo_asignacion_docente = 'DOCENTE';

    $sql = "SELECT COUNT(*) as total FROM participante_proyectos pp
            JOIN usuarios u ON pp.id_usuario = u.id
            WHERE pp.id_proyecto = ? AND pp.tipo_asignacion = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "is", $id_proyecto, $tipo_asignacion_docente);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $total);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    return $total;
}

function verificarDocentesAsignado($id_proyecto) {
    $total = contarDocentesAsignados($id_proyecto);
    return $total < 4;
}


function verificarDocenteAsignadoEnOtroProyecto($id_usuario) {
    global $conexion;
    $sql = "SELECT COUNT(*) as total FROM participante_proyectos WHERE id_usuario = ? AND tipo_asignacion = 'DOCENTE'";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_usuario);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $total);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    return $total > 0;
}

function asignarDocentesAProyecto($id_usuario, $id_proyecto, $tipo_asignacion) {
    global $conexion; // Utiliza la variable de conexión definida globalmente

    // Verifica si el docente ya está asignado a algún proyecto
    if (verificarDocenteAsignadoEnOtroProyecto($id_usuario)) {
        return false;
    }

    $fecha_actual = date('Y-m-d'); // Fecha actual en formato Año-Mes-Día

    $sql = "INSERT INTO participante_proyectos (id_usuario, id_proyecto, fecha, tipo_asignacion) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "iiss", $id_usuario, $id_proyecto, $fecha_actual, $tipo_asignacion);
    if (mysqli_stmt_execute($stmt)) {
        return true;
    } else {
        return false;
    }
    mysqli_stmt_close($stmt);
}

function asesorYaAsignado($id_usuario, $id_proyecto, $conexion) {
    
    $sql = "SELECT COUNT(*) FROM participante_proyectos WHERE id_usuario = ? AND id_proyecto = ? AND (tipo_asignacion = 'ASESOR' OR tipo_asignacion = 'DOCENTE')";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id_usuario, $id_proyecto);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    return $count > 0;
}

?>
