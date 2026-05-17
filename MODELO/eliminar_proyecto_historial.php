<?php

include_once("../MODELO/conexion.php");

function obtenerCategoriaProyecto($id_proyecto, $conexion) {
    // Aquí debes escribir la lógica para obtener la categoría del proyecto
    // por ejemplo:
    $sql = "SELECT categoria FROM proyectos WHERE id_proyecto = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id_proyecto);
    $stmt->execute();
    $stmt->bind_result($categoria);
    $stmt->fetch();
    $stmt->close();
    
    return $categoria;
}

function borrarProyecto($id_proyecto, $conexion) {
    $categoria = obtenerCategoriaProyecto($id_proyecto, $conexion);

    if ($categoria) {
        echo "La categoría del proyecto es: " . $categoria . "<br>";

        $stmt = $conexion->prepare("DELETE FROM proyectos WHERE id_proyecto = ?");
        $stmt->bind_param("i", $id_proyecto);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            // Redireccionar a historial_proyectos.php
            header("Location: ../VISTA/historial_proyectos.php");  
            exit();
        } else {
            echo "No se pudo eliminar el proyecto.";
        }

        $stmt->close();
    } else {
        echo "No se pudo determinar la categoría del proyecto.";
    }
}

// Verificar si se recibió el ID del proyecto para eliminar
if (isset($_GET['id_proyecto'])) {
    $id_proyecto = $_GET['id_proyecto'];
    borrarProyecto($id_proyecto, $conexion);
} else {
    echo "No se proporcionó un ID de proyecto para eliminar.";
}

?>
