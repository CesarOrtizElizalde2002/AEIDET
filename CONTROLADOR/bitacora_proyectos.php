<?php
// Controlador: guardarBitacora.php




include '../MODELO/bitacora_proyectos.php';

$idProyecto = $_POST['id_proyecto'] ?? null;
$informacion = $_POST['informacion'] ?? null;
$horaInicio = $_POST['hora_inicio'] . ':' . $_POST['minuto_inicio'];
$horaTermino = $_POST['hora_termino'] . ':' . $_POST['minuto_termino'];
$imagen = $_FILES['imagen_bitacora'] ?? null;
$rutaImagen = '';

if ($imagen && $imagen['tmp_name']) {
    $rutaImagen = file_get_contents($imagen['tmp_name']); // Leer el contenido del archivo
}


if ($idProyecto && $informacion && $horaInicio && $horaTermino && guardarBitacora($idProyecto, $informacion, $rutaImagen, $horaInicio, $horaTermino)) {
    header('Location: ../VISTA/asignar_info_bloque.php?id_proyecto=' . $idProyecto);
} else {
    echo "Error al guardar la información. Por favor, inténtelo de nuevo.";
}

?>
