<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

// Función para obtener todos los libros de un usuario específico con un tipo de ayuda específico
function obtenerLibrosPorUsuarioYTipoAyuda($conexion, $id_usuario, $id_tipo_ayuda) {
    $libros = array();
    $query = "SELECT id_biblioteca, titulo, link_biblioteca, descripcion, fecha_creacion FROM biblioteca_ayuda WHERE id_usuario = $id_usuario AND id_tipo_ayuda = $id_tipo_ayuda";
    $result = $conexion->query($query);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $libros[] = $row;
        }
    }
    return $libros;
}


// Función para agregar un libro a la base de datos
function agregarLibro($conexion, $titulo, $link_biblioteca, $descripcion, $id_tipo_ayuda, $fecha_creacion, $id_usuario) {
    $stmt = $conexion->prepare("INSERT INTO biblioteca_ayuda (titulo, link_biblioteca, descripcion, id_tipo_ayuda, id_usuario) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssii", $titulo, $link_biblioteca, $descripcion, $id_tipo_ayuda, $id_usuario);
    return $stmt->execute();
}

// Función para eliminar un libro de la base de datos
function eliminarLibro($conexion, $id_biblioteca) {
    $stmt = $conexion->prepare("DELETE FROM biblioteca_ayuda WHERE id_biblioteca = ?");
    $stmt->bind_param("i", $id_biblioteca);
    return $stmt->execute();
}
?>
