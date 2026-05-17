


<?php
function obtenerBloque() {
    include_once("../MODELO/conexion.php");

    $sql = "SELECT id_bloque, bloque FROM bloques_proyectos";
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
