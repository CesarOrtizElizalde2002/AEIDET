<?php
// Aquí debes incluir la lógica para conectarte a la base de datos
// y ejecutar la consulta para obtener la calificación del proyecto
// basada en el id_proyecto y el id_bloque proporcionados
include_once("../MODELO/conexion.php");

// Definición de la función para obtener la última calificación del proyecto
function obtenerUltimaCalificacionProyecto($id_proyecto, $id_bloque) {
    global $conexion;

    // Ejemplo de consulta SQL para seleccionar el último registro ordenado por fecha
    $sql = "SELECT calificacion, comentarios, fecha_calificacion FROM calificacion_proyecto WHERE id_proyecto = $id_proyecto AND id_bloque = $id_bloque ORDER BY fecha_calificacion DESC LIMIT 1";

    // Ejecuta la consulta
    $resultado = mysqli_query($conexion, $sql);

    // Verifica si la consulta fue exitosa
    if ($resultado) {
        // Si la consulta devuelve filas
        if (mysqli_num_rows($resultado) > 0) {
            // Obtiene el resultado como un array asociativo
            $fila = mysqli_fetch_assoc($resultado);
            // Devuelve la calificación, comentarios y fecha de calificación
            return $fila;
        } else {
            // Si no hay filas, devuelve un mensaje de error
            return array("error" => "No se encontró calificación para el proyecto y bloque especificados.");
        }
    } else {
        // Si hay un error en la consulta, devuelve un mensaje de error
        return array("error" => "Error al obtener la calificación del proyecto: " . mysqli_error($conexion));
    }
}
?>
