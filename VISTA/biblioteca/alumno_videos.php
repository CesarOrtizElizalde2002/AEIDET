<?php
// Inicia sesión al inicio
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🚫 Evitar que el navegador guarde la página en caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// ✅ Verificar que el admin haya iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}

// Incluir la conexión a la base de datos y el modelo
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');
require_once '../../MODELO/videos_mostrar.php';

// Incluir encabezado y navegación del alumno
include_once("../encabezados/encabezado_pie_alumnos.php");

// Obtener videos según búsqueda o todos
if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    $buscar = $_GET['buscar'];
    $videos = buscarLibros($conexion, $buscar); // Puedes renombrar a buscarVideos si quieres
} else {
    $videos = obtenerTodosLibros($conexion); // Puedes renombrar a obtenerTodosVideos si quieres
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Página de Videos</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_videos_alumn.css">
</head>
<body>
    <br><br><br>
    <h1>🔊 Videos disponibles para el 'ALUMNO' 🔊</h1>

    <!-- Barra de búsqueda -->
    <div class="busqueda-container">
        <input type="text" id="busqueda" class="busqueda-input" onkeyup="buscarVideos()" placeholder="Buscar videos...">
    </div>

    <div class="libros-list">
        <?php foreach ($videos as $video): ?>
            <div class='libro'>
                <h3><?= htmlspecialchars($video['titulo']) ?></h3>
                <a href='<?= htmlspecialchars($video['link_biblioteca']) ?>' target='_blank'>
                    <img src='../IMAGENES/youtube.png' alt='Ver Video' class='libro-thumbnail'>
                </a>
                <p><?= htmlspecialchars($video['descripcion']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        function buscarVideos() {
            var input = document.getElementById("busqueda");
            var filter = input.value.toUpperCase();
            var libros = document.getElementsByClassName("libro");

            for (var i = 0; i < libros.length; i++) {
                var libro = libros[i];
                var titulo = libro.getElementsByTagName("h3")[0];
                libro.style.display = titulo.innerHTML.toUpperCase().indexOf(filter) > -1 ? "" : "none";
            }
        }
    </script>
</body>
</html>

<?php
$conexion->close();
?>
