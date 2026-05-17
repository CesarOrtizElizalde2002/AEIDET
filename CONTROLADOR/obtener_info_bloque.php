<?php
include_once("../MODELO/conexion.php");

$id_bloque = $_GET['id_bloque'] ?? '';
$id_proyecto = $_GET['id_proyecto'] ?? '';

if ($id_bloque && $id_proyecto) {
    $sql = "SELECT actividad FROM actividades_proyectos WHERE id_bloque = ? AND id_proyecto = ? ORDER BY fecha_actividad DESC LIMIT 1";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id_bloque, $id_proyecto);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $actividad);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    echo $actividad;
} else {
    echo "No se proporcionó un ID de bloque o ID de proyecto válido.";
}

mysqli_close($conexion);
?>

