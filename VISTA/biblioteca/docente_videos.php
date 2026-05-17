<?php
     // Inicia sesión si aún no se ha iniciado
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}   
// 🚫 Evitar que el navegador guarde la página en caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
// Incluir la conexión a la base de datos
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

include_once("../encabezados/encabezado_pie_profesor.php");
require_once '../../MODELO/videos_mostrar.php';

// Obtener libros
if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    $buscar = $_GET['buscar'];
    $libros = buscarLibros($conexion, $buscar);
} else {
    $libros = obtenerTodosLibros($conexion);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Página de Libros</title>
    <link rel="stylesheet" href="../ESTILO/estilo_videos_alumn.css">
</head>
<body>
    <br><br><br>
    <h1>🔊  Videos disponibles para el 'DOCENTE' 🔊 </h1>

    <!-- Barra de búsqueda -->
    <div class="busqueda-container">
        <input type="text" id="busqueda" class="busqueda-input" onkeyup="buscarLibros()" placeholder="Buscar libros...">
    </div>

    <div class="libros-list">
        <?php foreach ($libros as $libro): ?>
            <div class='libro'>
                <h3><?php echo $libro['titulo']; ?></h3>
                <a href='<?php echo $libro['link_biblioteca']; ?>' target='_blank'>
                    <img src='../IMAGENES/youtube.png' alt='Ver Libro' class='libro-thumbnail'>
                </a>
                <p><?php echo $libro['descripcion']; ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        // Función para filtrar los libros mientras se escribe en la barra de búsqueda
        function buscarLibros() {
            var input, filter, libros, libro, titulo;
            input = document.getElementById("busqueda");
            filter = input.value.toUpperCase();
            libros = document.getElementsByClassName("libro");

            // Recorrer todos los libros y mostrar solo los que coincidan con la búsqueda
            for (var i = 0; i < libros.length; i++) {
                libro = libros[i];
                titulo = libro.getElementsByTagName("h3")[0];
                if (titulo.innerHTML.toUpperCase().indexOf(filter) > -1) {
                    libro.style.display = "";
                } else {
                    libro.style.display = "none";
                }
            }
        }
    </script>
</body>
</html>

<?php
// Cerrar la conexión a la base de datos
$conexion->close();
?>
