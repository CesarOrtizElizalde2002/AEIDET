<?php
// Incluir la conexión a la base de datos
require_once '../MODELO/conexion.php';

// Asegúrate de que los datos necesarios están presentes
if(isset($_POST['id_biblioteca']) && isset($_POST['titulo']) && isset($_POST['link_biblioteca']) && isset($_POST['descripcion'])){
    $id_biblioteca = (int)$_POST['id_biblioteca'];
    $titulo = $_POST['titulo'];
    $link_biblioteca = $_POST['link_biblioteca'];
    $descripcion = $_POST['descripcion'];

    // Preparar la consulta para actualizar el libro
    $stmt = $conexion->prepare("UPDATE biblioteca_ayuda SET titulo = ?, link_biblioteca = ?, descripcion = ? WHERE id_biblioteca = ?");
    if ($stmt === false) {
        die("Error preparando la consulta: " . $conexion->error);
    }
    $stmt->bind_param("sssi", $titulo, $link_biblioteca, $descripcion, $id_biblioteca);

    // Ejecutar la actualización
    if($stmt->execute()){
        echo "<script>alert('Libro actualizado con éxito.'); window.location.href='../VISTA/pagina_videos.php';</script>";
    } else {
        echo "<script>alert('Error al actualizar el libro.'); window.location.href='modificar_videos.php?id_biblioteca=".$id_biblioteca."';</script>";
    }

    // Cerrar la sentencia y la conexión
    $stmt->close();
    $conexion->close();
} else {
    echo "Datos insuficientes para la actualización.";
}
?>
