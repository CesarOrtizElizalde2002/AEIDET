<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

function modificarLibro($conexion, $id_biblioteca, $titulo, $link_biblioteca, $descripcion) {
    $stmt = $conexion->prepare("UPDATE biblioteca_ayuda SET titulo = ?, link_biblioteca = ?, descripcion = ? WHERE id_biblioteca = ?");
    $stmt->bind_param("sssi", $titulo, $link_biblioteca, $descripcion, $id_biblioteca);
    return $stmt->execute();
}

function obtenerInformacionLibroPorId($conexion, $id_biblioteca) {
    $stmt = $conexion->prepare("SELECT id_biblioteca, titulo, link_biblioteca, descripcion FROM biblioteca_ayuda WHERE id_biblioteca = ?");
    $stmt->bind_param("i", $id_biblioteca);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}
?>
