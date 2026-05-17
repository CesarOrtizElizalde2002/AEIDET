<?php
        // Inicia la sesión antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
       include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_local.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de los proyectos </title>
    <link rel="stylesheet" href="../ESTILO/estilo_mostrar_historial.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            // Función para cargar los proyectos al cargar la página
            function cargarProyectos() {
                $.ajax({
                    url: '../CONTROLADOR/mostrar_proyectos_historial.php',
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
                    url: '../MODELO/buscar_proyecto.historialphp.php',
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
    <h2>'HISTORIAL DE PROYECTOS FINALIZADOS'</h2>
    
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

