<?php
include_once("../MODELO/conexion.php");

function obtenerBloque() {
    global $conexion;

    $id_proyecto = $_GET['id_proyecto'] ?? '';

    if (!$id_proyecto) return [];

    // Obtener tipo del proyecto
    $sql_tipo = "SELECT tipo_proyecto FROM proyectos WHERE id_proyecto = ?";
    $stmt_tipo = mysqli_prepare($conexion, $sql_tipo);
    mysqli_stmt_bind_param($stmt_tipo, "i", $id_proyecto);
    mysqli_stmt_execute($stmt_tipo);
    mysqli_stmt_bind_result($stmt_tipo, $tipo_proyecto);
    mysqli_stmt_fetch($stmt_tipo);
    mysqli_stmt_close($stmt_tipo);

    if (!$tipo_proyecto) return [];

    // Traer bloques correspondientes al tipo del proyecto
    $sql = "SELECT b.id_bloque, b.nombre_bloque AS bloque, c.calificacion
            FROM bloques b
            LEFT JOIN calificacion_proyecto c
                ON b.id_bloque = c.id_bloque AND c.id_proyecto = ?
            WHERE UPPER(b.tipo) = UPPER(?) 
            ORDER BY b.orden";

    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "is", $id_proyecto, $tipo_proyecto);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);
    $bloques = [];

    if ($resultado) {
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $fila['calificacion'] = $fila['calificacion'] ?? "S/C"; 
            $bloques[] = $fila;
        }
    }

    mysqli_stmt_close($stmt);
    return $bloques;
}
?>