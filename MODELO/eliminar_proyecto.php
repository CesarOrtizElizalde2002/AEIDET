<?php

function obtenerCategoriaProyecto($id_proyecto, $conexion) {
    $stmt = $conexion->prepare("SELECT categoria FROM proyectos WHERE id_proyecto = ?");
    $stmt->bind_param("i", $id_proyecto);
    $stmt->execute();
    $stmt->bind_result($categoria);
    $stmt->fetch();

    $stmt->close();

    return $categoria;
}

function borrarProyecto($id_proyecto) {
    include_once("../MODELO/conexion.php");

    $categoria = obtenerCategoriaProyecto($id_proyecto, $conexion);

    if ($categoria) {
        echo "La categoría del proyecto es: " . $categoria . "<br>";

        $stmt = $conexion->prepare("DELETE FROM proyectos WHERE id_proyecto = ?");
        $stmt->bind_param("i", $id_proyecto);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            if ($categoria == "ALUMNO") {
                header("Location: ../VISTA/vista_proyecto_admin.php");  
                exit();
            } elseif ($categoria == "PROFESOR") {
                header("Location: ../VISTA/vista_proyecto_profesores.php");  
                exit();
            }
        } else {
            echo "No se pudo eliminar el proyecto.";
        }

        $stmt->close();
    } else {
        echo "No se pudo determinar la categoría del proyecto.";
    }

    $conexion->close();
}

if (isset($_GET['id_proyecto'])) {
    $id_proyecto = $_GET['id_proyecto'];
    borrarProyecto($id_proyecto);
} else {
    echo "No se proporcionó un ID de proyecto válido.";
    // Opcional: Puedes redirigir a una página de error si no se proporciona un ID válido
    // header("Location: ../VISTA/error.php");
    // exit();
}

?>
