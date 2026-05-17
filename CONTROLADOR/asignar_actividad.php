<?php
include_once("../MODELO/conexion.php");

$id_bloque = $_POST['id_bloque'] ?? '';
$id_proyecto = $_POST['id_proyecto'] ?? '';
$actividad = $_POST['actividad'] ?? '';

if ($id_bloque && $id_proyecto && $actividad) {
    // Obtener la actividad existente para compararla con la nueva
    $sql_obtener_actividad = "SELECT actividad FROM actividades_proyectos WHERE id_proyecto = ? AND id_bloque = ?";
    $stmt_obtener_actividad = mysqli_prepare($conexion, $sql_obtener_actividad);
    mysqli_stmt_bind_param($stmt_obtener_actividad, "ii", $id_proyecto, $id_bloque);
    mysqli_stmt_execute($stmt_obtener_actividad);
    mysqli_stmt_bind_result($stmt_obtener_actividad, $actividad_existente);
    mysqli_stmt_fetch($stmt_obtener_actividad);
    mysqli_stmt_close($stmt_obtener_actividad);

    // Verificar si la actividad es diferente
    if ($actividad != $actividad_existente) {
        // Eliminar cualquier registro existente con el mismo id_proyecto e id_bloque en la tabla actividades_proyectos
        $sql_delete_actividades = "DELETE FROM actividades_proyectos WHERE id_proyecto = ? AND id_bloque = ?";
        $stmt_delete_actividades = mysqli_prepare($conexion, $sql_delete_actividades);
        mysqli_stmt_bind_param($stmt_delete_actividades, "ii", $id_proyecto, $id_bloque);
        mysqli_stmt_execute($stmt_delete_actividades);
        mysqli_stmt_close($stmt_delete_actividades);

        // Eliminar cualquier registro existente con el mismo id_proyecto e id_bloque en la tabla calificacion_proyecto
        $sql_delete_calificacion = "DELETE FROM calificacion_proyecto WHERE id_proyecto = ? AND id_bloque = ?";
        $stmt_delete_calificacion = mysqli_prepare($conexion, $sql_delete_calificacion);
        mysqli_stmt_bind_param($stmt_delete_calificacion, "ii", $id_proyecto, $id_bloque);
        mysqli_stmt_execute($stmt_delete_calificacion);
        mysqli_stmt_close($stmt_delete_calificacion);

        // Insertar la nueva actividad
        $sql_insert = "INSERT INTO actividades_proyectos (id_proyecto, id_bloque, actividad, fecha_actividad) VALUES (?, ?, ?, NOW())";
        $stmt_insert = mysqli_prepare($conexion, $sql_insert);
        mysqli_stmt_bind_param($stmt_insert, "iis", $id_proyecto, $id_bloque, $actividad);

        if (mysqli_stmt_execute($stmt_insert)) {
            // Obtener la categoría del proyecto
            $sql_categoria = "SELECT categoria FROM proyectos WHERE id_proyecto = ?";
            $stmt_categoria = mysqli_prepare($conexion, $sql_categoria);
            mysqli_stmt_bind_param($stmt_categoria, "i", $id_proyecto);
            mysqli_stmt_execute($stmt_categoria);
            mysqli_stmt_bind_result($stmt_categoria, $categoria);
            mysqli_stmt_fetch($stmt_categoria);
            mysqli_stmt_close($stmt_categoria);

            // Redirigir según la categoría
            if ($categoria === 'ALUMNO') {
                $redireccion = "../VISTA/asignar_info_bloque.php?id_proyecto={$id_proyecto}";
            } elseif ($categoria === 'PROFESOR') {
                $redireccion = "../VISTA/asignar_info_bloque_profesor.php?id_proyecto={$id_proyecto}";
            } else {
                // Manejo de categorías desconocidas
                echo "Categoría de proyecto desconocida.";
                exit();
            }

            // Redireccionar
            header("Location: $redireccion");
            exit();
        } else {
            // Manejo del error
            echo "Error al asignar actividad.";
        }
        mysqli_stmt_close($stmt_insert);
    } else {
        // La actividad es la misma, no necesitas hacer nada
        echo "La actividad es la misma, no se realizó ninguna acción.";
    }
} else {
    // Manejo del error, faltan datos
    echo "Todos los campos son obligatorios.";
}

mysqli_close($conexion);
?>
