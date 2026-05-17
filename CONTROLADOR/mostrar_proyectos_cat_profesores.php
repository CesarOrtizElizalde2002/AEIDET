<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../MODELO/conexion.php");

$texto = isset($_POST['texto']) ? $_POST['texto'] : "";

// La institución del usuario SIEMPRE debe venir desde la sesión
$id_institucion = "";
if (isset($_SESSION['id_institucion']) && $_SESSION['rol'] != 4) { 
    // Si NO es superadmin, filtrar por su institución
    $id_institucion = $_SESSION['id_institucion'];
}

// Consulta base
$sql = "SELECT 
            p.id_proyecto,
            p.nombre_proyecto,
            p.imagen,
            i.nombre_Insti AS institucion
        FROM proyectos p
        INNER JOIN instituciones i ON p.id_institucion = i.cct
        WHERE p.categoria = 'PROFESOR'
          AND p.fecha_termino IS NULL";

// Parámetros dinámicos
$params = [];
$types  = "";

// Filtro texto
if (!empty($texto)) {
    $sql     .= " AND p.nombre_proyecto LIKE ?";
    $params[] = '%' . $texto . '%';
    $types   .= "s";
}

// Filtro institución SOLO SI es admin local
if (!empty($id_institucion)) {
    $sql     .= " AND p.id_institucion = ?";
    $params[] = $id_institucion;
    $types   .= "s"; // CCT es string
}

$stmt = $conexion->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$resultado = $stmt->get_result();


if ($resultado && $resultado->num_rows > 0) {
    while ($proyecto = $resultado->fetch_assoc()) {
        $srcImagen = '../IMAGENES/prueba_3.png';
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
                    </div>
                </a>
              </div>";
    }
} else {
    echo "<div>No se encontraron proyectos</div>";
}

mysqli_close($conexion);
?>