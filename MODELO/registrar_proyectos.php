<?php
require_once '../MODELO/conexion.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function registrarProyecto($id_usuario, $nombre_proyecto, $descripcion_proyecto, $modalidad, $tipo_proyecto, $categoria, $linea_investigacion) {
    global $conexion;

    // Obtener la institución desde la sesión del admin/usuario
    $id_institucion = $_SESSION['id_institucion'];

    // Nuevo INSERT con id_institucion
    $sql = "INSERT INTO proyectos 
            (id_usuario, id_institucion, nombre_proyecto, descripcion_proyecto, modalidad, tipo_proyecto, categoria, linea_investigacion, fecha_proyecto) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "isssssss", // tipos
        $id_usuario,
        $id_institucion,
        $nombre_proyecto,
        $descripcion_proyecto,
        $modalidad,
		$tipo_proyecto,
        $categoria,
        $linea_investigacion
    );

    $resultado = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $resultado;
}
?>
