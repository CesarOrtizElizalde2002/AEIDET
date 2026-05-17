<?php
        // Inicia la sesión antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once("../MODELO/conexion.php");
error_log("SESSION id_institucion: " . ($_SESSION['id_institucion'] ?? 'NULL'));

$texto = isset($_POST['texto']) ? $_POST['texto'] : "";
$id_institucion = isset($_SESSION['id_institucion']) ? $_SESSION['id_institucion'] : null;

$sql = "SELECT 
            p.id_proyecto,
            p.nombre_proyecto,
            p.imagen,
            i.nombre_Insti AS institucion
        FROM proyectos p
        INNER JOIN instituciones i ON p.id_institucion = i.cct
        WHERE p.categoria = 'ALUMNO'
          AND p.fecha_termino IS NULL";

// Filtro por texto
$params = [];
$types  = "";

if (!empty($texto)) {
    $sql     .= " AND p.nombre_proyecto LIKE ?";
    $params[] = '%' . $texto . '%';
    $types   .= "s";
}

// Filtro automático por institución del admin
if (!empty($id_institucion)) {
    $sql     .= " AND p.id_institucion = ?";
    $params[] = $id_institucion;
    $types   .= "i"; // porque cct es alfanumérico
}

$stmt = $conexion->prepare($sql);
if ($stmt === false) {
    die('Error en la preparación: ' . $conexion->error);
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado && $resultado->num_rows > 0) {
    while ($proyecto = $resultado->fetch_assoc()) {
        $srcImagen = '../IMAGENES/prueba_1.png';
        if (!empty($proyecto['imagen'])) {
            $rutaImagenTemporal = "../IMAGENES/{$proyecto['id_proyecto']}.jpg";
            file_put_contents($rutaImagenTemporal, $proyecto['imagen']);
            $srcImagen = $rutaImagenTemporal;
        }

        echo "<div class='proyecto'>
                <a href='../VISTA/mostrar/mostrar_proyectos.php?id_proyecto={$proyecto['id_proyecto']}'>
                    <div class='imagen-proyecto'>
                        <img src='{$srcImagen}'>
                    </div>
                    <div class='detalle-proyecto'>
                        <strong>Nombre del Proyecto:</strong>
                        <div class='valor-detalle-proyecto'>{$proyecto['nombre_proyecto']}</div>
                        <strong>Institución:</strong>
                        <div class='valor-detalle-proyecto'>{$proyecto['institucion']}</div>
                    </div>
                </a>
              </div>";
    }
} else {
    echo "<div>No se encontraron proyectos</div>";
}

mysqli_close($conexion);
?>