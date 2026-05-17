<?php
// Incluir el modelo de proyecto
require_once '../MODELO/modificar_proyectos.php';

// Verificar si se proporciona el ID del proyecto
if(isset($_POST['id_proyecto'])){
    $id_proyecto = $_POST['id_proyecto'];
    $nombre_proyecto = $_POST['nombre_proyecto'];
    $descripcion_proyecto = $_POST['descripcion_proyecto'];

    $modelo_proyecto = new Proyecto();
    $exito = $modelo_proyecto->actualizarProyecto($id_proyecto, $nombre_proyecto, $descripcion_proyecto);

    if ($exito) {
        echo "Proyecto actualizado correctamente.";
    } else {
        echo "Error al actualizar el proyecto.";
    }
} else {
    echo "ID no proporcionado.";
}
?>
