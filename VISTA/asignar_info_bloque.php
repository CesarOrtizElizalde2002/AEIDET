<?php
// Inicia la sesión antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
 ini_set('display_errors', 1);
error_reporting(E_ALL);
// Asegúrate de iniciar sesión y verificar permisos aquí si es necesario
$id_bloque = $_GET['id_bloque'] ?? '';
$id_proyecto = $_GET['id_proyecto'] ?? ''; // Obtén estos valores de los parámetros GET

?>

<!DOCTYPE html>
<html lang="es">
<?php
// Vista de alumno con editor Pell
include_once("encabezados/encabezado_pie_alumnos.php");
$id_proyecto = filter_input(INPUT_GET, 'id_proyecto', FILTER_SANITIZE_NUMBER_INT);
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}
$id_usuario = $_SESSION['id_usuario'];

include_once("../MODELO/conexion.php");

// Obtener datos del proyecto
$nombre_proyecto   = "";
$modalidad_proyecto = "";
if ($id_proyecto) {
    $sql = "SELECT nombre_proyecto, modalidad FROM proyectos WHERE id_proyecto = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_proyecto);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $nombre_proyecto, $modalidad_proyecto);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Avance del Proyecto - Alumno</title>
    <link rel="stylesheet" href="../ESTILO/estilo_avance_proyectos_emprendimientossss.css">

    <!-- Pell -->
    <link rel="stylesheet" href="https://unpkg.com/pell/dist/pell.css"/>
    <script src="https://unpkg.com/pell/dist/pell.min.js"></script>

    <style>
        /* Desplegable */
        .contenidoDesplegable { display: none; margin-top: 16px; }
        .contenidoDesplegable.activo { display: block; border-bottom: 1px solid #ccc; }

        /* Layout bloques + editor */
        .botonesYFormulario { display: flex; gap: 16px; }
        .sidebar { flex: 0 0 250px; overflow-y: auto; box-sizing: border-box; padding: 25px;}
        .editor-container { flex: 1; display: flex; flex-direction: column; }
        .editor-wrapper { flex: 1; min-height: 500px; border: 1px solid #8a8a8a; box-sizing: border-box; display: flex; flex-direction: column; }
        .barra-superior-editor { display: flex; align-items: center; justify-content: center; padding: 8px; background-color: #f0f0f0; font-size: 20px; border-bottom: 1px solid #ccc; }

        /* Pell */
        .pell-actionbar { display: flex; background-color: #ffffff00; border-bottom: 0; gap: 8px; justify-content: center; }
        .pell-button { display: flex; background-color: #5a5a5a; border: none; cursor: pointer; height: 40px; width: 40px; vertical-align: top; }
        .pell-content {
    box-sizing: border-box;
    height: 750px;
    outline: 0;
    overflow-y: auto;
    padding: 10px;
}
            button, input, optgroup, select, textarea {
    margin: 10px;
}
        /* Formulario de calificación */
        #formularioCalificacion { margin-top: 16px; }
        #botonCalificacion.con-contenido { background-color: #4caf50; color: white; }

        /* Bitácora */
        .form-container { display: flex; gap: 16px; }
        .left-column, .right-column { flex: 1; display: flex; flex-direction: column; gap: 8px; }
        .time-controls { display: flex; gap: 4px; align-items: center; }
    </style>
</head>
<body>
    <h2>Avance del Proyecto: <?= htmlspecialchars($nombre_proyecto) ?></h2>
    <h3>Modalidad: <?= htmlspecialchars($modalidad_proyecto) ?></h3>

    <!-- Panel desplegable bloques + editor -->
    <button class="botonDesplegable">MOSTRAR AVANCE DEL PROYECTO</button>
        
    <div class="contenidoDesplegable">
        <div class="botonesYFormulario">
            <!-- Lista de bloques -->
            <aside class="sidebar">
                <h3>Bloques del Proyecto</h3>
                <ul class="listaBloques">
                    <?php
                    include '../CONTROLADOR/asignar_bloque.php';
                    $bloques = obtenerBloque();
                    if ($bloques) {
                        foreach ($bloques as $b) {
                            $id = htmlspecialchars($b['id_bloque']);
                            $cal = htmlspecialchars($b['calificacion']);
                            $nombreBloqueJS = json_encode($b['bloque']);
                            echo "<li>
                                <button class='botonBloque' id='bloque{$id}' onclick='seleccionarBloque({$id}, {$id_proyecto}, {$nombreBloqueJS})'>
                                    ". htmlspecialchars($b['bloque']) ."<br>
                                    Calificación: {$cal}
                                </button>
                            </li>";
                        }
                    } else { echo "<p>No hay bloques disponibles.</p>"; }
                    ?>
                </ul>
            </aside>

            <!-- Contenedor editor y formulario -->
            <div class="editor-container">
                <form action="../CONTROLADOR/asignar_actividad.php" method="POST" onsubmit="return validarFormulario()">
                    <input type="hidden" name="id_proyecto" value="<?= $id_proyecto ?>">
                    <input type="hidden" id="idBloqueSeleccionado" name="id_bloque">
                    <input type="hidden" id="actividadField" name="actividad">
					<br>
                    <div class="editor-wrapper">
                        <div class="barra-superior-editor">
                            <strong>Bloque actual:</strong> <span id="nombreBloqueActual">Ninguno</span>
                        </div>
                        <div id="pell-editor"></div>
                    </div>
					<br>
                    <input type="submit" value="Guardar Avance">
                    <br><br>

                    <!-- Sección de calificación -->
                    <h2>CALIFICACIÓN DEL BLOQUE ASIGNADA POR EL ASESOR</h2>
                    <div id="calificacionProyecto" data-label="Calificación:"></div>
                    <div id="comentariosProyecto" data-label="Comentarios:"></div>
                    <div id="fechaCalificacionProyecto" data-label="Fecha de calificación:"></div>
                </form>
                    <br>
            </div>
        </div>
    </div>
    <!-- Panel bitácora -->
    <button class="botonDesplegable">AÑADIR BITÁCORA DEL PROYECTO</button>
    <div class="contenidoDesplegable">
        <form action="../CONTROLADOR/bitacora_proyectos.php" method="post" enctype="multipart/form-data">
            <div class="form-container">
                <div class="left-column">
                    <input type="hidden" name="id_proyecto" value="<?= $id_proyecto ?>">
                    <label for="informacionBitacora">Información:</label>
                    <textarea id="informacionBitacora" name="informacion" required></textarea>
                </div>
                <div class="right-column">
                    <div class="time-controls">
                        <label for="horaInicio">Hora de Inicio:</label>
                        <select id="horaInicio" name="hora_inicio" required>
                            <?php for($i=0;$i<24;$i++): ?>
                                <option value="<?= str_pad($i,2,"0",STR_PAD_LEFT) ?>"><?= str_pad($i,2,"0",STR_PAD_LEFT) ?></option>
                            <?php endfor; ?>
                        </select>:
                        <select id="minutoInicio" name="minuto_inicio" required>
                            <?php for($i=0;$i<60;$i+=5): ?>
                                <option value="<?= str_pad($i,2,"0",STR_PAD_LEFT) ?>"><?= str_pad($i,2,"0",STR_PAD_LEFT) ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="time-controls">
                        <label for="horaTermino">Hora de Término:</label>
                        <select id="horaTermino" name="hora_termino" required>
                            <?php for($i=0;$i<24;$i++): ?>
                                <option value="<?= str_pad($i,2,"0",STR_PAD_LEFT) ?>"><?= str_pad($i,2,"0",STR_PAD_LEFT) ?></option>
                            <?php endfor; ?>
                        </select>:
                        <select id="minutoTermino" name="minuto_termino" required>
                            <?php for($i=0;$i<60;$i+=5): ?>
                                <option value="<?= str_pad($i,2,"0",STR_PAD_LEFT) ?>"><?= str_pad($i,2,"0",STR_PAD_LEFT) ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="file-upload">
                        <label for="imagenBitacora">Cargar Imagen:</label>
                        <input type="file" id="imagenBitacora" name="imagen_bitacora">
                    </div>
                    <button type="submit">Guardar en Bitácora</button>
                </div>
            </div>
                <br>
        </form>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Desplegable
            document.querySelectorAll('.botonDesplegable').forEach(btn => {
                btn.addEventListener('click', () => {
                    btn.nextElementSibling.classList.toggle('activo');
                });
            });

            // Inicializar Pell
            pell.init({
                element: document.getElementById('pell-editor'),
                onChange: html => { document.getElementById('actividadField').value = html; },
                actions: [
                    'bold', 'italic', 'underline', 'olist', 'ulist', 'link', 'image',
                    { name:'centrar', icon:'>A<', title:'Centrar texto', result:()=>document.execCommand('justifyCenter') },
                    { name:'aumentar', icon:'A+', title:'Aumentar tamaño', result:()=>document.execCommand('fontSize', false, '5') },
                    { name:'reducir', icon:'A−', title:'Reducir tamaño', result:()=>document.execCommand('fontSize', false, '2') }
                ]
            });
        });

        // Selección de bloque y actualización de Pell + calificaciones
        function seleccionarBloque(idBloque, idProyecto, nombreBloque) {
            document.getElementById('idBloqueSeleccionado').value = idBloque;
            document.getElementById('nombreBloqueActual').textContent = nombreBloque;

            document.querySelectorAll('.botonBloque').forEach(b => b.classList.remove('seleccionado'));
            const boton = document.getElementById('bloque' + idBloque);
            if (boton) boton.classList.add('seleccionado');

            // Traer avance
            const xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if(this.readyState===4 && this.status===200){
                    const resp = this.responseText.trim();
                    document.querySelector('.pell-content').innerHTML = resp;
                    document.getElementById('actividadField').value = resp;
                }
            };
            xhttp.open("GET", `../CONTROLADOR/obtener_info_bloque.php?id_bloque=${idBloque}&id_proyecto=${idProyecto}`, true);
            xhttp.send();

            // Traer calificación
            const xhttpCal = new XMLHttpRequest();
            xhttpCal.onreadystatechange = function(){
                if(this.readyState===4 && this.status===200){
                    const data = JSON.parse(this.responseText);
                    document.getElementById('calificacionProyecto').innerText = " " + data.calificacion;
                    document.getElementById('comentariosProyecto').innerText = " " + data.comentarios;
                    document.getElementById('fechaCalificacionProyecto').innerText = " " + data.fecha_calificacion;
                    const btnCal = document.getElementById('botonCalificacion');
                    if(data.calificacion !== null && data.calificacion !== '') btnCal.classList.add('con-contenido');
                    else btnCal.classList.remove('con-contenido');
                }
            };
            xhttpCal.open("GET", `../CONTROLADOR/obtener_calificacion_proyecto.php?id_proyecto=${idProyecto}&id_bloque=${idBloque}`, true);
            xhttpCal.send();
        }

        // Validación de formulario
        function validarFormulario(){
            if(!document.getElementById('idBloqueSeleccionado').value){
                alert('Selecciona primero un bloque del proyecto.');
                return false;
            }
            return true;
        }
    </script>
        <br>
</body>
        <br>
</html>
