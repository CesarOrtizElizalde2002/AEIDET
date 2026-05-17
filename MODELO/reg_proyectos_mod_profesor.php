<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../MODELO/conexion.php");

if (isset($_SESSION['id_usuario'])) {

    $id_usuario = $_SESSION['id_usuario'];
    $id_institucion = $_SESSION['id_institucion']; // ← IMPORTANTE: institución del profesor

    $nombre_proyecto = strtoupper($_POST['nombre_proyecto']);
    $descripcion_proyecto = strtoupper($_POST['descripcion_proyecto']);
    $modalidad = $_POST['modalidad'];
    $categoria = $_POST['categoria'];
    $linea_investigacion = $_POST['linea_investigacion'];

    if (!$conexion) {
        die("Conexión fallida: " . mysqli_connect_error());
    }

    // Insert COMPLETO incluyendo id_institucion
    $sql = "INSERT INTO proyectos 
        (id_usuario, id_institucion, nombre_proyecto, descripcion_proyecto, modalidad, categoria, linea_investigacion, fecha_proyecto) 
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "issssss",
        $id_usuario,
        $id_institucion,
        $nombre_proyecto,
        $descripcion_proyecto,
        $modalidad,
        $categoria,
        $linea_investigacion
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: ../VISTA/mostrar_proyectos_mod_profesores.php");
        exit;
    } else {
        echo "Error al registrar el proyecto: " . mysqli_error($conexion);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);

} else {
    echo "Usuario no autenticado.";
}
?>
