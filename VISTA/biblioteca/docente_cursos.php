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

// Incluir el archivo que contiene las funciones de cursos
require_once '../../MODELO/cursos_mostrar.php';

include_once("../encabezados/encabezado_pie_profesor.php");

// Obtener cursos
if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    $buscar = $_GET['buscar'];
    $cursos = buscarCursos($conexion, $buscar);
} else {
    $cursos = obtenerTodosCursos($conexion);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Página de Cursos</title>
    <link rel="stylesheet" href="../ESTILO/estilo_cursos.css">
</head>
<body>
    <br><br><br>

    <h1>📚 Cursos disponibles para el docente 📚</h1>

    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get" class="busqueda-container">
        <input type="text" id="busqueda" name="buscar" class="busqueda-input" placeholder="Buscar cursos" onkeyup="buscarCursos()">
    </form>

    <div class="cursos-list">
        <?php foreach ($cursos as $curso): ?>
            <div class='curso'>
                <h3><?php echo $curso['titulo']; ?></h3>
                <a href='<?php echo $curso['link_biblioteca']; ?>' target='_blank'>
                    <img src="data:image/jpeg;base64,<?php echo base64_encode($curso['imagen_biblioteca']); ?>" alt="Imagen del curso">
                </a>
                <p><?php echo $curso['descripcion']; ?></p>
                <p>Fecha del curso: <?php echo $curso['fecha_de_curso']; ?></p>
                
            </div><br>
        <?php endforeach; ?>
    </div>

    <script>
        function buscarCursos() {
            var input = document.getElementById("busqueda");
            var filter = input.value.toUpperCase();
            var cursos = document.getElementsByClassName("curso");

            for (var i = 0; i < cursos.length; i++) {
                var curso = cursos[i];
                var titulo = curso.getElementsByTagName("h3")[0];
                if (titulo.innerHTML.toUpperCase().indexOf(filter) > -1) {
                    curso.style.display = "";
                } else {
                    curso.style.display = "none";
                }
            }
        }
    </script>
</body>
</html>

<?php
// Cerrar la conexión a la base de datos al final del archivo
$conexion->close();
?>
