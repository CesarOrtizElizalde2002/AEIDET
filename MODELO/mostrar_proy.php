<?php
// Incluye el archivo de conexión solo una vez
include_once("../MODELO/conexion.php");

function obtenerProyectos() {
    global $conexion;

    // Obtener los proyectos junto con las imágenes asociadas
    $sqlProyectos = "SELECT p.id_proyecto, p.nombre_proyecto, ip.imagen
                     FROM proyectos p
                     LEFT JOIN imagenes_proyectos ip ON p.id_proyecto = ip.id_proyecto";
    $resultadoProyectos = mysqli_query($conexion, $sqlProyectos);
    $proyectos = [];
    if (mysqli_num_rows($resultadoProyectos) > 0) {
        while ($proyecto = mysqli_fetch_assoc($resultadoProyectos)) {
            // Decodificar la imagen si está presente
            if (!empty($proyecto['imagen'])) {
                $proyecto['imagen'] = base64_encode($proyecto['imagen']);
            }
            $proyectos[$proyecto['id_proyecto']] = $proyecto;
        }
    }

    mysqli_close($conexion);
    return $proyectos;
}
?>
