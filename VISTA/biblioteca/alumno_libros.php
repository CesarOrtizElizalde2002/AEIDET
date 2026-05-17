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

// Incluir la conexión a la base de datos
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

// Incluir funciones para manejar libros
require_once '../../MODELO/libros_mostrar.php';

// Incluir encabezado y navegación del alumno
include_once("../encabezados/encabezado_pie_alumnos.php");

// Obtener libros según búsqueda o todos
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
    <link rel="stylesheet" href="../../ESTILO/estilo_libros_alumno.css">
</head>
<body>
    <br><br><br>

    <h1>📚 Libros disponibles para el 'ALUMNO' 📚</h1>

    <form action="<?= $_SERVER['PHP_SELF']; ?>" method="get" class="busqueda-container">
        <input type="text" id="busqueda" name="buscar" class="busqueda-input" placeholder="Buscar libros" onkeyup="buscarLibros()">
    </form>

    <div class="libros-list">
        <?php foreach ($libros as $libro): ?>
            <div class='libro'>
                <h3><?= htmlspecialchars($libro['titulo']) ?></h3>
                <p><?= htmlspecialchars($libro['descripcion']) ?></p>
                <a href='<?= htmlspecialchars($libro['link_biblioteca']) ?>' target='_blank' class='ver-btn'>Ver libro cargado (PDF)</a>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        function buscarLibros() {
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
