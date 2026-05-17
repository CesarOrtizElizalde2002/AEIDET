<?php
// Asegúrate de iniciar sesión y verificar permisos aquí si es necesario
$id_bloque = $_GET['id_bloque'] ?? '';
$id_proyecto = $_GET['id_proyecto'] ?? ''; // Obtén estos valores de los parámetros GET

include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_profesor.php');
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Asignar Avance</title>
    <link rel="stylesheet" href="../ESTILO/estilo_avance_proyec.css">

    <!-- Agrega el script de TinyMCE con tu clave de API -->
    
    <script src="https://cdn.tiny.cloud/1/7o0ppqwhhfjgvz71x7apvfcd08o7akrxtqcddsymvvvayytm/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var botonesDesplegables = document.querySelectorAll('.botonDesplegable');

            botonesDesplegables.forEach(function (boton) {
                boton.addEventListener('click', function () {
                    var contenido = this.nextElementSibling;

                    // Cambia la lógica para verificar si el contenido está visible o no
                    if (contenido.style.maxHeight === '50px' || !contenido.style.maxHeight) {
                        contenido.style.maxHeight = contenido.scrollHeight + "1000px";
                    } else {
                        contenido.style.maxHeight = '500px';
                    }
                });
            });

            // Inicializa TinyMCE en el textarea con id "nuevoEditor"
            tinymce.init({
                selector: '#nuevoEditor',
                height: 500,
                plugins: 'link image code',
                toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image code'
            });
        });
    </script>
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
				include_once($_SERVER['DOCUMENT_ROOT'].'cet/MODELO/mostrar_avance_alumno.php');
                $bloques = obtenerBloque();
                if (count($bloques) > 0) {
                    foreach ($bloques as $bloque) {
                        echo "<button class='botonBloque' id='bloque{$bloque['id_bloque']}' onclick='seleccionarBloque(" . htmlspecialchars($bloque['id_bloque']) . "," . htmlspecialchars($id_proyecto) . ")'>" . htmlspecialchars($bloque['bloque']) . "</button>";


                    }
                } else {
                    echo "<p>No se encontraron bloques disponibles.</p>";
                }
                ?>
                <!-- Formulario con el editor TinyMCE -->
                <BR>
                <form action="cet/CONTROLADOR/asignar_actividad.php" method="POST" onsubmit="return validarFormulario(this)">
                    <input type="hidden" name="id_proyecto" value="<?php echo $id_proyecto; ?>">
                    <!-- Agrega un campo oculto para almacenar el id_bloque -->
                    <input type="hidden" id="idBloqueSeleccionado" name="id_bloque" value="">
                    <br>
                    <textarea id="nuevoEditor" name="actividad"></textarea>
                    <br>
                   
                </form>
            </div>
        </div>
        <br>
        
    <script>
    // Función para seleccionar un bloque
    function seleccionarBloque(idBloque, idProyecto) {
        document.getElementById('idBloqueSeleccionado').value = idBloque;

        // Llamada AJAX para obtener la información del bloque seleccionado
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function () {
            if (this.readyState == 4 && this.status == 200) {
                // Mostrar la información en el textarea
                tinymce.activeEditor.setContent(this.responseText);
            }
        };
        xhttp.open("GET", "cet/CONTROLADOR/obtener_info_bloque.php?id_bloque=" + idBloque + "&id_proyecto=" + idProyecto, true);
        xhttp.send();

        alert('Bloque seleccionado: ' + idBloque);
    }

    
</script>
</body>





            </tbody>
        </table>

        <form action="../CONTROLADOR/registrar_calificacion.php" method="POST">
            <h2>Asignar Calificacion </h2>
            <input type="text" name="comentario" placeholder="Comentario" required>
            <input type="text" name="calificacion" placeholder="Calificacion" required>
            <br><br>
            <input type="submit" value="Asignar Calificación">
        </form>
</div>
<br><br>
<h2>REALIZAR EVALUACION DEL BLOQUE </h2>
<div class="contenido">



    </div>
<br><br>
</body>
<br><br>
</html>


