<?php
// Inicia la sesión antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Asegúrate de iniciar sesión y verificar permisos aquí si es necesario
$id_bloque = $_GET['id_bloque'] ?? '';
$id_proyecto = $_GET['id_proyecto'] ?? ''; // Obtén estos valores de los parámetros GET
$id_proyecto = filter_input(INPUT_GET, 'id_proyecto', FILTER_SANITIZE_NUMBER_INT); // Obtenido y filtrado de manera segura

// Aquí podrías validar que tanto $id_bloque como $id_proyecto sean válidos
include_once("../VISTA/encabezado_pie_alumnos.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Avance</title>
    <link rel="stylesheet" href="../ESTILO/estilo_avance_proye.css">
    <script src="https://cdn.jsdelivr.net/simplemde/latest/simplemde.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/simplemde/latest/simplemde.min.css">
</head>
<body>
    <br><br><br><br>
    <h2>Avance del Proyecto de investigación y desarrollo tecnológico</h2>
    <div id="contenedorBotones">
        <button class="botonDesplegable">MOSTRAR AVANCES DEL PROYECTO</button>
        <div class="contenidoDesplegable">
            <br>

            <div class="botonesYFormulario">
                <?php
                include '../CONTROLADOR/asignar_bloque.php';
                $bloques = obtenerBloque();
                if (count($bloques) > 0) {
                    foreach ($bloques as $bloque) {
                        echo "<a href='../VISTA/formulario_avance.php?id_bloque=" . htmlspecialchars($bloque['id_bloque']) . "&id_proyecto=" . htmlspecialchars($id_proyecto) . "' class='botonBloque'>" . htmlspecialchars($bloque['bloque']) . "</a>";
                    }
                } else {
                    echo "<p>No se encontraron bloques disponibles.</p>";
                }
                ?>
                <!-- Formulario del editor de texto -->
                <form action="../CONTROLADOR/asignar_actividad.php" method="POST">
                    <input type="hidden" name="id_proyecto" value="<?php echo $id_proyecto; ?>">
                    
                    <textarea id="actividad" name="actividad" required rows="4"></textarea>

    <script>
        // Inicializar el editor simplemde
        var simplemde = new SimpleMDE({
            element: document.getElementById("actividad"),
            forceSync: true,  // Sincronizar cambios al enviar el formulario
            autosave: {
                enabled: true,
                uniqueId: "actividad"  // ID único para el editor
            }
        });
    </script>                    <input type="submit" value="Enviar Avance">
                </form>
            </div>
        </div>
        <br>
        <button class="botonDesplegable">Comentarios</button>
        <div class="contenidoDesplegable">
            <p>Sección para ver o añadir comentarios sobre el proyecto...</p>
        </div>
    </div>
</body>

<br><br><br><br>

</html>
