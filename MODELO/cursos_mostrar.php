<?php
// MODELO/libros_mostrar.php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

function buscarCursos($conexion, $buscar) {
    $stmt = $conexion->prepare("SELECT id_biblioteca, titulo, link_biblioteca, descripcion, imagen_biblioteca, fecha_de_curso FROM biblioteca_ayuda WHERE titulo LIKE ? AND id_tipo_ayuda = 5");
    $buscar_param = "%{$buscar}%";
    $stmt->bind_param("s", $buscar_param);
    $stmt->execute();
    $result = $stmt->get_result();
    $cursos = [];
    while ($row = $result->fetch_assoc()) {
        $cursos[] = $row;
    }
    $stmt->close();
    return $cursos;
}

function obtenerTodosCursos($conexion) {
    $result = $conexion->query("SELECT id_biblioteca, titulo, link_biblioteca, imagen_biblioteca, descripcion, fecha_de_curso FROM biblioteca_ayuda WHERE id_tipo_ayuda = 5");
    $cursos = [];
    while ($row = $result->fetch_assoc()) {
        $cursos[] = $row;
    }
    return $cursos;
}
?>
