<?php
include_once("../MODELO/conexion.php");
session_start();

if (!isset($_SESSION['id_institucion'])) {
    die("No hay institución en sesión.");
}

$id_institucion = $_SESSION['id_institucion'];

if (isset($_POST['texto'])) {

    if (!$conexion) {
        die("Conexión fallida: " . mysqli_connect_error());
    }

    $texto = $_POST['texto'];

    $sql = "SELECT id_proyecto, nombre_proyecto, imagen
            FROM proyectos
            WHERE nombre_proyecto LIKE ?
              AND categoria = 'PROFESOR'
              AND fecha_termino IS NULL
              AND id_institucion = ?";

    $stmt = $conexion->prepare($sql);
    if ($stmt === false) {
        die("Error preparando SQL: " . $conexion->error);
    }

    $param = '%' . $texto . '%';
    $stmt->bind_param("si", $param, $id_institucion);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $proyectos = [];

    while ($proyecto = $resultado->fetch_assoc()) {
        if (!empty($proyecto['imagen'])) {
            $proyecto['imagen'] = base64_encode($proyecto['imagen']);
        }
        $proyectos[] = $proyecto;
    }

    if (count($proyectos) > 0) {

        foreach ($proyectos as $proyecto) {

            $srcImagen = '../IMAGENES/prueba_3.png';

            if (!empty($proyecto['imagen'])) {
                $rutaImagenTemporal = "../IMAGENES/{$proyecto['id_proyecto']}.jpg";
                file_put_contents($rutaImagenTemporal, base64_decode($proyecto['imagen']));
                $srcImagen = $rutaImagenTemporal;
            }

            echo "
            <div class='proyecto'>
                <a href='../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=".$proyecto['id_proyecto']."'>
                    <div class='imagen-proyecto'>
                        <img src='$srcImagen'>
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
