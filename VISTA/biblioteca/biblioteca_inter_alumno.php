<?php
     // Inicia sesión si aún no se ha iniciado
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}   
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_alumnos.php');
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../../ESTILO/estilo_biblioteca.css">
    </head>


<body>
<br><br><br><br>
    <h1>📚 BIBIOTECA VIRTUAL 📚</h1>
    <title>BIBIOTECA VIRTUAL</title>
    <div class="container">
        <div class="block">
        
            <h2>Libros</h2>
            <img src="../../IMAGENES/Libro.jpg" alt="Libros">
            <div class="content">
                <!-- Código PHP para mostrar los libros -->
                <?php
                // Aquí iría el código PHP para obtener y mostrar los libros
                ?>
            </div>
            <a href="alumno_libros.php" class="btn">Ver mas</a>
        </div>
        <div class="block">
            <h2>Videos</h2>
            <img src="../../IMAGENES/videos.png" alt="Videos">
            <div class="content">
                <!-- Código PHP para mostrar los videos -->
                <?php
                // Aquí iría el código PHP para obtener y mostrar los videos
                ?>
            </div>
            <a href="alumno_videos.php" class="btn">Ver mas</a>
        </div>
        <div class="block">
            <h2>Cursos</h2>
            <img src="../../IMAGENES/Moodlee.jpg" alt="Cursos">
            <div class="content">
                <!-- Código PHP para mostrar los cursos -->
                <?php
                // Aquí iría el código PHP para obtener y mostrar los cursos
                ?>
            </div>
            <a href="alumno_cursos.php" class="btn">Ver mas</a>
        </div>
    </div>
</body>

</html>