<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

if (isset($_POST['texto'])) {
    $texto = $_POST['texto'];
    $sql = "SELECT p.id_proyecto, p.nombre_proyecto, p.imagen, p.categoria
            FROM proyectos p
            LEFT JOIN proyectos hp ON p.id_proyecto = hp.id_proyecto
            WHERE p.nombre_proyecto LIKE '%$texto%' AND hp.fecha_termino IS NOT NULL";
} else {
    // Si no se proporciona ningún texto de búsqueda, obtener todos los proyectos con fecha de término definida
    $sql = "SELECT p.id_proyecto, p.nombre_proyecto, p.imagen, p.categoria
            FROM proyectos p
            LEFT JOIN proyectos hp ON p.id_proyecto = hp.id_proyecto
            WHERE hp.fecha_termino IS NOT NULL";
}

$resultado = mysqli_query($conexion, $sql);
$proyectos = [];
if (mysqli_num_rows($resultado) > 0) {
    while ($proyecto = mysqli_fetch_assoc($resultado)) {
        $proyectos[] = $proyecto;
    }
    foreach ($proyectos as $proyecto) {
        $srcImagen = '../IMAGENES/prueba_1.png'; // Imagen por defecto para la categoría ALUMNO
        if ($proyecto['categoria'] == 'PROFESOR') {
            $srcImagen = '../IMAGENES/prueba_3.png'; // Cambiar la imagen si la categoría es PROFESOR
        }
        if (!empty($proyecto['imagen'])) {
            $rutaImagenTemporal = "../IMAGENES/{$proyecto['id_proyecto']}.jpg";
            file_put_contents($rutaImagenTemporal, $proyecto['imagen']); // No es necesario decodificar
            $srcImagen = $rutaImagenTemporal;
        }

        echo "<div class='proyecto'>
                <a href='../VISTA/mostrar/mostrar_proyectos_historial.php?id_proyecto=".$proyecto['id_proyecto']."'>
                    
                    <div class='detalle-proyecto'>
                        <strong>NOMBRE:</strong>
                        <div class='valor-detalle-proyecto'>".$proyecto['nombre_proyecto']."</div>
                    </div>
                    <br>
                    <div class='imagen-proyecto'>
                        <img src='" . $srcImagen ."'>
                    </div>
                    
                </a>
            </div>";
    }
} else {
    echo "<div>No se encontraron proyectos con fecha de término definida</div>";
}

mysqli_close($conexion);
?>
