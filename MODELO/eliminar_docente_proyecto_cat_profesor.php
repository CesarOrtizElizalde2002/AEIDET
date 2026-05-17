<?php
require_once '../MODELO/conexion.php';

if (isset($_GET['id']) && isset($_GET['id_proyecto'])) {
    $id_usuario = $_GET['id'];
    $id_proyecto = $_GET['id_proyecto'];

    // Realizar la lógica para eliminar al asesor del proyecto
    if (eliminarAsesorDelProyecto($id_usuario, $id_proyecto)) {
        // Redirige con un mensaje de éxito
        header('Location: ../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=' . $id_proyecto . '&mensaje=asesor_eliminado');
        exit;
    } else {
        // Redirige con un mensaje de error genérico si la eliminación falló
        header('Location: ../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=' . $id_proyecto . '&error=error_eliminacion');
        exit;
    }
}

function eliminarAsesorDelProyecto($id_usuario, $id_proyecto) {
    global $conexion;

    // Realizar la consulta para eliminar al asesor del proyecto con tipo_asignacion 'ASESOR'
    $sql = "DELETE FROM participante_proyectos WHERE id_usuario = ? AND id_proyecto = ? AND tipo_asignacion = 'DOCENTE'";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id_usuario, $id_proyecto);
    $ejecutado = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Retornar true si la eliminación fue exitosa, o false si falló
    return $ejecutado;
}

?>
