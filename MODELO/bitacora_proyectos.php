<?php
require_once '../MODELO/conexion.php';  // Asegúrate de que esta ruta es correcta

function guardarBitacora($idProyecto, $informacion, $imagen, $horaInicio, $horaTermino) {
    global $conexion;

    $stmt = $conexion->prepare("INSERT INTO bitacora (id_proyecto, informacion, imagen_bitacora, fecha_bitacora, hora_inicio, hora_termino) VALUES (?, ?, ?, NOW(), ?, ?)");
    if ($stmt === false) {
        die('MySQL prepare error: ' . $conexion->error);
    }

    $null = NULL; // Necesario para bindear el BLOB
    $stmt->bind_param("isbss", $idProyecto, $informacion, $null, $horaInicio, $horaTermino);
    $stmt->send_long_data(2, $imagen); // Enviar el contenido binario

    $result = $stmt->execute();
    if ($result === false) {
        die('Execute error: ' . $stmt->error);
    }

    $stmt->close();
    $conexion->close();

    return $result;
}


?>