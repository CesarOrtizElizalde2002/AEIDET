<?php
// Incluir la conexión a la base de datos
require_once '../MODELO/conexion.php';

// Asegúrate de que los datos necesarios están presentes
if(isset($_POST['id_biblioteca'], $_POST['titulo'], $_POST['link_biblioteca'], $_POST['descripcion'], $_POST['fecha_de_curso'])){
    $id_biblioteca = (int)$_POST['id_biblioteca'];
    $titulo = $_POST['titulo'];
    $link_biblioteca = $_POST['link_biblioteca'];
    $descripcion = $_POST['descripcion'];
    $fecha_de_curso = $_POST['fecha_de_curso'];

    // Preparar la consulta para actualizar el curso
    $stmt = $conexion->prepare("UPDATE biblioteca_ayuda SET titulo = ?, link_biblioteca = ?, descripcion = ?, fecha_de_curso = ? WHERE id_biblioteca = ?");
    if ($stmt === false) {
        die("Error preparando la consulta: " . $conexion->error);
    }
    $stmt->bind_param("ssssi", $titulo, $link_biblioteca, $descripcion, $fecha_de_curso, $id_biblioteca);

    // Ejecutar la actualización
    if($stmt->execute()){
        echo "<script>alert('Curso actualizado con éxito.'); window.location.href='../VISTA/pagina_cursos.php';</script>";
    } else {
        echo "<script>alert('Error al actualizar el curso.'); window.location.href='modificar_curso.php?id_biblioteca=".$id_biblioteca."';</script>";
    }

    // Cerrar la sentencia y la conexión
    $stmt->close();
    $conexion->close();
} else {
    echo "Datos insuficientes para la actualización.";
}
?>
