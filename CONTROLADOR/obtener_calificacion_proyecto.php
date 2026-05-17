<?php
// Aquí debes incluir la lógica para conectarte a la base de datos
// y ejecutar la consulta para obtener la calificación del proyecto
// basada en el id_proyecto y el id_bloque proporcionados
include_once("../MODELO/modelo_calificacion.php");

// Obtén los parámetros de la solicitud
$id_proyecto = $_GET['id_proyecto'] ?? '';
$id_bloque = $_GET['id_bloque'] ?? '';

if (!empty($id_proyecto) && !empty($id_bloque)) {
    // Llama a la función del modelo para obtener la calificación del proyecto
    $calificacion = obtenerUltimaCalificacionProyecto($id_proyecto, $id_bloque);

    // Devuelve la calificación como respuesta
    echo json_encode($calificacion);
} else {
    // Si falta algún parámetro, devuelve un mensaje de error
    echo json_encode(array("error" => "Faltan parámetros para obtener la calificación del proyecto."));
}
?>
