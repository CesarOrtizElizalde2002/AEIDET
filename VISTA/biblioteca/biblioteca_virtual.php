<?php
// Inicia sesión al inicio
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🚫 Evitar caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// ✅ Verificar sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}

include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_local.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_biblioteca.css">
    <!-- Framework gob.mx -->
    <link href="https://framework-gb.cdn.gob.mx/assets/styles/main.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1; /* ocupa todo el espacio y empuja el footer */
            padding: 20px;
        }
        footer {
            width: 100%;   /* ocupa todo el ancho */
            margin-top: auto; /* se queda al fondo */
            display: block;
            clear: both;
        }
    </style>
</head>
<body>

<main>
    <div class="container">
        <div class="block">
            <h2>Libros</h2>
            <img src="../../IMAGENES/Libro.jpg" alt="Libros">
            <div class="content">
                <?php
                // Aquí iría el código PHP para mostrar los libros
                ?>
            </div>
            <a href="pagina_libros.php" class="btn">Ver más</a>
        </div>
        <div class="block">
            <h2>Videos</h2>
            <img src="../../IMAGENES/videos.png" alt="Videos">
            <div class="content">
                <?php
                // Aquí iría el código PHP para mostrar los videos
                ?>
            </div>
            <a href="pagina_videos.php" class="btn">Ver más</a>
        </div>
        <div class="block">
            <h2>Cursos</h2>
            <img src="../../IMAGENES/Moodlee.jpg" alt="Cursos">
            <div class="content">
                <?php
                // Aquí iría el código PHP para mostrar los cursos
                ?>
            </div>
            <a href="pagina_cursos.php" class="btn">Ver más</a>
        </div>
    </div>
</main>

<!-- PIE DE PÁGINA oficial gob.mx -->
<footer>
    <script src="https://framework-gb.cdn.gob.mx/gobmx.js"></script>
</footer>

</body>
</html>
