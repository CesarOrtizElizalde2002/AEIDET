<?php
// Inicia la sesión antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluye el encabezado del admin (que muestra nombre y navegación)
include_once("../VISTA/encabezados/encabezado_pie_admin_local.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyectos de Emprendimiento Categoria Profesores</title>
    <link rel="stylesheet" href="../ESTILO/estilo_mostrar_proyectoss.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            // Función para cargar los proyectos al cargar la página
            function cargarProyectos() {
                $.ajax({
                    url: '../CONTROLADOR/mostrar_proyectos_cat_profesores.php',
                    method: 'GET',
                    success: function(response){
                        $('.contenedor-proyectos').html(response);
                    }
                });
            }

            // Llamar a la función de carga de proyectos al cargar la página
            cargarProyectos();

            // Función para realizar la búsqueda de proyectos
            $('#buscar').keyup(function(){
                var texto = $(this).val();
                $.ajax({
                    url: '../MODELO/buscador_profesores.php',
                    method: 'POST',
                    data: {texto: texto},
                    success: function(response){
                        $('.contenedor-proyectos').html(response);
                    }
                });
            });
        });
    </script>
</head>
<body>
    <br><br><br><br>
    <h2>PROYECTOS DE (ALIDET) CATEGORIA 'PROFESORES'</h2>
    
    <!-- Formulario de búsqueda -->
    <input type="text" id="buscar" placeholder="Buscar por nombre del proyecto">
    <br>  
    <!-- Contenedor de proyectos -->
    <div class="contenedor-proyectos">
        <!-- Proyectos se cargarán aquí automáticamente al cargar la página -->
    </div>
    <br><br><br>
</body>
</html>
