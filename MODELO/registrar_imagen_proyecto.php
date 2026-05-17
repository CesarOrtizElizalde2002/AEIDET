<?php
require_once '../MODELO/conexion.php';

if(isset($_POST['id_proyecto']) && !empty($_FILES['imagen']['tmp_name'])) {
    $id_proyecto = $_POST['id_proyecto'];
    $imagen_temporal = $_FILES['imagen']['tmp_name'];

    // Leer la nueva imagen como un blob
    $nueva_imagen_binario = file_get_contents($imagen_temporal);

    // Divide la imagen en partes más pequeñas
    $chunkSize = 1024 * 1024; // Tamaño del fragmento en bytes (1 MB en este ejemplo)
    $chunks = str_split($nueva_imagen_binario, $chunkSize);

    // Consulta SQL para obtener la categoría del proyecto y la imagen actual
    $sql_info_proyecto = "SELECT categoria, imagen FROM proyectos WHERE id_proyecto = ?";
    $stmt_info_proyecto = $conexion->prepare($sql_info_proyecto);
    $stmt_info_proyecto->bind_param("i", $id_proyecto);
    $stmt_info_proyecto->execute();
    $stmt_info_proyecto->store_result();

    if ($stmt_info_proyecto->num_rows > 0) {
        $stmt_info_proyecto->bind_result($categoria, $imagen_actual);
        $stmt_info_proyecto->fetch();

        // Definir la URL de redirección basada en la categoría del proyecto
        if ($categoria == "ALUMNO") {
            $url_redireccion = "../VISTA/vista_proyecto_admin.php?id_proyecto={$id_proyecto}";
        } elseif ($categoria == "PROFESOR") {
            $url_redireccion = "../VISTA/vista_proyecto_profesores.php?id_proyecto={$id_proyecto}";
        } else {
            // Si la categoría no es ni ALUMNO ni PROFESOR, manejar el error
            echo "<script>alert('La categoría del proyecto no es válida.'); history.go(-1);</script>";
            exit;
        }

        // Eliminar la imagen actual si existe
        if (!empty($imagen_actual)) {
            $sql_eliminar_imagen = "UPDATE proyectos SET imagen = NULL WHERE id_proyecto = ?";
            $stmt_eliminar_imagen = $conexion->prepare($sql_eliminar_imagen);
            $stmt_eliminar_imagen->bind_param("i", $id_proyecto);
            $stmt_eliminar_imagen->execute();
        }

        // Insertar la nueva imagen en partes más pequeñas
        foreach ($chunks as $chunk) {
            $sql_insertar_imagen = "UPDATE proyectos SET imagen = CONCAT(IFNULL(imagen,''), ?) WHERE id_proyecto = ?";
            $stmt_insertar_imagen = $conexion->prepare($sql_insertar_imagen);
            $stmt_insertar_imagen->bind_param("si", $chunk, $id_proyecto);
            $stmt_insertar_imagen->execute();
        }

        echo "<script>window.location.href='{$url_redireccion}';</script>";
    } else {
        // Si no se encuentra el proyecto, manejar el error
        echo "<script>alert('El proyecto no existe.'); history.go(-1);</script>";
    }
} else {
    echo "Datos insuficientes o archivo no enviado.";
}
?>
