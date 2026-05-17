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
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_profesor.php');
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../../ESTILO/estilo_biblioteca.css">
    </head>


<body>
<br><br><br><br>
    <h1>📚 Bienvenido a la biblioteca virtual  📚</h1>
    <br> 
    <div class="container">
        <div class="block">
        
            <h2>Libros</h2>
            <img src="../../IMAGENES/Libro.jpg" alt="Libros">
            <div class="content">
                <!-- C贸digo PHP para mostrar los libros -->
                <?php
                // Aqu铆 ir铆a el c贸digo PHP para obtener y mostrar los libros
                ?>
            </div>
            <a href="docente_libros.php" class="btn">Ver mas</a>
        </div>
        <div class="block">
            <h2>Videos</h2>
            <img src="../../IMAGENES/videos.png" alt="Videos">
            <div class="content">
                <!-- C贸digo PHP para mostrar los videos -->
                <?php
                // Aqu铆 ir铆a el c贸digo PHP para obtener y mostrar los videos
                ?>
            </div>
            <a href="docente_videos.php" class="btn">Ver mas</a>
        </div>
        <div class="block">
            <h2>Cursos</h2>
            <img src="../../IMAGENES/Moodlee.jpg" alt="Cursos">
            <div class="content">
                <!-- C贸digo PHP para mostrar los cursos -->
                <?php
                // Aqu铆 ir铆a el c贸digo PHP para obtener y mostrar los cursos
                ?>
            </div>
            <a href="docente_cursos.php" class="btn">Ver mas</a>
        </div>
    </div>
</body><br>

</html>