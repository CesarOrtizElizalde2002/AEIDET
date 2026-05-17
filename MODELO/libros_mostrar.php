<?php
// MODELO/biblioteca_modelo.php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

function buscarLibros($conexion, $buscar) {
    $stmt = $conexion->prepare("SELECT id_biblioteca, titulo, link_biblioteca, descripcion, fecha_creacion FROM biblioteca_ayuda WHERE titulo LIKE ? AND id_tipo_ayuda = 1");
    $buscar_param = "%{$buscar}%";
    $stmt->bind_param("s", $buscar_param);
    $stmt->execute();
    $result = $stmt->get_result();
    $libros = [];
    while ($row = $result->fetch_assoc()) {
        $libros[] = $row;
    }
    $stmt->close();
    return $libros;
}

function obtenerTodosLibros($conexion) {
    $result = $conexion->query("SELECT id_biblioteca, titulo, link_biblioteca, descripcion, fecha_creacion FROM biblioteca_ayuda WHERE id_tipo_ayuda = 1");
    $libros = [];
    while ($row = $result->fetch_assoc()) {
        $libros[] = $row;
    }
    return $libros;
}
?>
