<?php


function obtenerBloque() {
    include_once("../MODELO/conexion.php");

    $sql = "SELECT bp.id_bloque, bp.bloque, cp.calificacion
            FROM bloques_proyectos bp
            LEFT JOIN calificaciones_proyectos cp ON bp.id_bloque = cp.id_bloque";
    $resultado = mysqli_query($conexion, $sql);

    $bloques = [];
    if (mysqli_num_rows($resultado) > 0) {
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $bloques[] = $fila;
        }
    }

    mysqli_close($conexion);
    return $bloques;
}

?>
