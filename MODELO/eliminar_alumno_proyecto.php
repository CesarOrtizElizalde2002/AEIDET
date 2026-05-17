<?php
require_once '../MODELO/conexion.php';

if (isset($_GET['id']) && isset($_GET['id_proyecto'])) {
    $id_usuario = $_GET['id'];
    $id_proyecto = $_GET['id_proyecto'];

    // Realizar la lógica para eliminar al asesor del proyecto
    if (eliminarAlumnoDelProyecto($id_usuario, $id_proyecto)) {
        // Redirige con un mensaje de éxito
        header('Location: ../VISTA/mostrar_proyectos_profesores.php?id_proyecto=' . $id_proyecto . '&mensaje=alumno_eliminado');
        exit;
    } else {
        // Redirige con un mensaje de error genérico si la eliminación falló
        header('Location: ../VISTA/mostrar_proyectos_profesores.php?id_proyecto=' . $id_proyecto . '&error=error_eliminacion');
        exit;
    }
}

function eliminarAlumnoDelProyecto($id_usuario, $id_proyecto) {
    global $conexion;

    // Realizar la consulta para eliminar al asesor del proyecto
    $sql = "DELETE FROM participante_proyectos WHERE id_usuario = ? AND id_proyecto = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id_usuario, $id_proyecto);
    $ejecutado = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Retornar true si la eliminación fue exitosa, o false si falló
    return $ejecutado;
}
?>
