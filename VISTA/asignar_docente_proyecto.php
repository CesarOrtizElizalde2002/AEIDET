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

include_once("../VISTA/encabezado_y_pie_admin.php"); 
 $id_proyecto = $_GET['id_proyecto'] ?? '';?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Asesor a Proyecto</title>
    <link rel="stylesheet" href="../ESTILO/estilo_mostrar_tablas_generaless.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            function loadAsesores(query = "") {
                var id_proyecto = "<?php echo $_GET['id_proyecto']; ?>";
                $.ajax({
                    url: "../CONTROLADOR/buscar_docente_profesores.php",
                    method: "GET",
                    data: {search: query, id_proyecto: id_proyecto},
                    success: function(data) {
                        $("#asesoresTable tbody").html(data);
                    }
                });
            }

            $("#search").on("keyup", function() {
                var query = $(this).val();
                loadAsesores(query);
            });

            // Load all asesores initially
            loadAsesores();
        });
    </script>
</head>
<body>
    <br><br><br><br>
    <div style="padding: 20px;">
        <h2>Asignar docente al  proyecto categoria 'PROFESOR'</h2>
        
        <!-- Formulario de búsqueda -->
        <input type="text" id="search" placeholder="Buscar por nombre, apellido paterno o materno">

        <!-- Tabla de Asesores -->
        <table id="asesoresTable">
            <thead>
                <tr>
                    <th>NOMBRE</th>
                    <th>APELLIDO PATERNO</th>
                    <th>APELLIDO MATERNO</th>
                    <th>CORREO</th>
                    <th>PROY ASIGNADO</th>
                    <th>ACCIÓN</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include '../CONTROLADOR/asignar_docente_proyecto.php';
                   $docentes = obtenerDocentesAsignados($id_proyecto);

                foreach ($docentes as $docente) {
                    echo "<tr>
                            <td>".$docente['nombre']."</td>
                            <td>".$docente['apellido_paterno']."</td>
                            <td>".$docente['apellido_materno']."</td>
                            <td>".$docente['usuario']."</td>
                            <td>ASIGNADO A: ".$docente['asignado']."</td>
                            <td>

                                <a href='../CONTROLADOR/asignar_docente_proyecto.php?id=".$docente['id']."&id_proyecto=".$id_proyecto."' class='btn-pequeno btn-asignar_asesor' onclick='return confirm(\"¿Estás seguro que deseas asignar a este docente?\");'>ASIGNAR</a>

                                <a href='../MODELO/eliminar_docente_proyecto_cat_profesor.php?id=".$docente['id']."&id_proyecto=".$id_proyecto."' class='btn-pequeno btn-eliminar_asesor' onclick='return confirm(\"¿Estás seguro que deseas eliminar a este docente del proyecto?\");'>SALIR PROYECTO</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <br><br>
</body>

</html>
