<?php
include_once("../MODELO/conexion.php");
 ini_set('display_errors', 1);
error_reporting(E_ALL);



if (isset($_POST['texto'])) {
    if (!$conexion) {
        die("Conexión fallida: " . mysqli_connect_error());
    }

    $texto = $_POST['texto'];
    $sql = "SELECT p.id_proyecto, p.nombre_proyecto, p.categoria, ip.imagen
            FROM proyectos p
            LEFT JOIN proyectos ip ON p.id_proyecto = ip.id_proyecto
            WHERE p.nombre_proyecto LIKE ? AND p.fecha_termino IS NOT NULL";

    $stmt = $conexion->prepare($sql);
    if ($stmt === false) {
        die('Error en la preparación de la consulta: ' . $conexion->error);
    }
    
    $param = '%' . $texto . '%';
    $stmt->bind_param("s", $param);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $proyectos = [];
    if ($resultado->num_rows > 0) {
        while ($proyecto = $resultado->fetch_assoc()) {
            if (!empty($proyecto['imagen'])) {
                $proyecto['imagen'] = base64_encode($proyecto['imagen']);
            }
            $proyectos[] = $proyecto;
        }

        foreach ($proyectos as $proyecto) {
            $srcImagen = '';

            // Determinar la ruta de la imagen dependiendo de la categoría del proyecto
            if (empty($proyecto['imagen'])) {
                if ($proyecto['categoria'] === 'ALUMNO') {
                    $srcImagen = '../IMAGENES/prueba_1.png';
                } elseif ($proyecto['categoria'] === 'PROFESOR') {
                    $srcImagen = '../IMAGENES/prueba_3.png';
                } else {
                    // En caso de que no haya categoría definida o sea diferente de ALUMNO o PROFESOR
                    // Puedes definir una imagen por defecto o manejarlo de otra manera según tus necesidades
                    $srcImagen = '../IMAGENES/imagen_default.png';
                }
            } else {
                // Si hay una imagen guardada, mostrarla
                $rutaImagenTemporal = "../IMAGENES/{$proyecto['id_proyecto']}.jpg";
                if (file_put_contents($rutaImagenTemporal, base64_decode($proyecto['imagen']))) {
                    $srcImagen = $rutaImagenTemporal;
                } else {
                    // En caso de error al escribir la imagen, mostrar una imagen por defecto
                    $srcImagen = '../IMAGENES/imagen_default.png';
                }
            }

            echo "<div class='proyecto'>
                    <a href='../VISTA/mostrar/mostrar_proyectos_historial.php?id_proyecto=".$proyecto['id_proyecto']."'>
                        <div class='imagen-proyecto'>
                            <img src='" . $srcImagen ."'>
                        </div>
                        <div class='detalle-proyecto'>
                            <strong>Nombre del Proyecto:</strong>
                            <div class='valor-detalle-proyecto'>".$proyecto['nombre_proyecto']."</div>
                        </div>
                    </a>
                </div>";
        }
    } else {
        echo "<div>No se encontraron proyectos</div>";
    }

    mysqli_close($conexion);
}
?>
