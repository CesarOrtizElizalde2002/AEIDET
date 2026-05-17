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

// 🧩 Ahora sí puedes incluir encabezado y conexión
include_once("../encabezados/encabezado_pie_alumnos.php");
// Verifica que el usuario esté logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}

// Incluir la conexión a la base de datos
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

// Incluir el archivo que contiene las funciones de cursos
require_once '../../MODELO/cursos_mostrar.php';

// Obtener cursos según búsqueda o todos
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
    <link rel="stylesheet" href="../../ESTILO/estilo_cursos.css">
</head>
<body>
    <br><br><br><br>

    <h1>📚 Cursos disponibles para el alumno 📚</h1>

    <form action="<?= $_SERVER['PHP_SELF']; ?>" method="get" class="busqueda-container">
        <input type="text" id="busqueda" name="buscar" class="busqueda-input" placeholder="Buscar cursos" onkeyup="buscarCursos()">
    </form>

    <div class="cursos-list">
        <?php foreach ($cursos as $curso): ?>
            <div class='curso'>
                <h3><?= htmlspecialchars($curso['titulo']) ?></h3>
                <a href='<?= htmlspecialchars($curso['link_biblioteca']) ?>' target='_blank'>
                    <img src="data:image/jpeg;base64,<?= base64_encode($curso['imagen_biblioteca']) ?>" alt="Imagen del curso">
                </a>
                <p><?= htmlspecialchars($curso['descripcion']) ?></p>
                <p>Fecha del curso: <?= htmlspecialchars($curso['fecha_de_curso']) ?></p>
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
                curso.style.display = titulo.innerHTML.toUpperCase().indexOf(filter) > -1 ? "" : "none";
            }
        }
    </script>
</body>
</html>

<?php
$conexion->close();
?>
