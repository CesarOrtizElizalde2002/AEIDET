<?php
include_once("../MODELO/conexion.php");

$id_bloque = $_POST['id_bloque'] ?? '';
$id_proyecto = $_POST['id_proyecto'] ?? '';
$actividad = $_POST['actividad'] ?? '';

if ($id_bloque && $id_proyecto && $actividad) {
    // Note que se elimina el marcador de parámetro para fecha_actividad y se usa NOW() directamente en la consulta
    $sql = "INSERT INTO actividades_proyectos (id_proyecto, id_bloque, actividad, fecha_actividad) VALUES (?, ?, ?, NOW())";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "iis", $id_proyecto, $id_bloque, $actividad);
    
    if (mysqli_stmt_execute($stmt)) {
        // Redirecciona manteniendo el id_proyecto en la URL
        header("Location: ../VISTA/asignar_info_bloque_profesor.php?id_proyecto={$id_proyecto}");
        exit();
    } else {
        // Manejo del error
        echo "Error al asignar actividad.";
    }
    mysqli_stmt_close($stmt);
} else {
    // Manejo del error, faltan datos
    echo "Todos los campos son obligatorios.";
}

mysqli_close($conexion);
?>
