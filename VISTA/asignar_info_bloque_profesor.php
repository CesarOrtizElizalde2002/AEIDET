<?php
// Inicia la sesión antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ini_set('display_errors', 1);
error_reporting(E_ALL);

include_once("encabezados/encabezado_pie_profesor.php");

$id_proyecto = filter_input(INPUT_GET, 'id_proyecto', FILTER_SANITIZE_NUMBER_INT);
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}
$id_usuario = $_SESSION['id_usuario'];

include_once("../MODELO/conexion.php");

// Verificar si el profesor es también participante del proyecto (autor)
$rolUsuario = "";

// Consulta para conocer el rol del usuario en el proyecto
$rolQuery = "
    SELECT tipo_asignacion 
    FROM participante_proyectos 
    WHERE id_usuario = ? AND id_proyecto = ?
    LIMIT 1
";
$stmtRol = $conexion->prepare($rolQuery);
$stmtRol->bind_param("ii", $id_usuario, $id_proyecto);
$stmtRol->execute();
$resultRol = $stmtRol->get_result();

if ($resultRol && $rowRol = $resultRol->fetch_assoc()) {
    $rolUsuario = $rowRol['tipo_asignacion']; // AUTOR, METODOLOGICO, TECNICO, etc.
}
$stmtRol->close();

// Determinar si el usuario NO debe calificar
$usuarioEsAutor = ($rolUsuario === "AUTOR");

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
    <title>Asignar Avance - Profesor</title>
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
            height: 520px;
            outline: 0;
            overflow-y: auto;
            padding: 10px;
        }
        button, input, optgroup, select, textarea { margin: 10px; }

        /* Formulario de calificación */
        #formularioCalificacion { margin-top: 16px; display: none; border-top: 1px solid #ddd; padding-top: 12px; }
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
                <!-- Form para guardar avance (profesor puede guardar observaciones/ediciones) -->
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

                    <!-- Sección de calificación (profesor) -->
                    <?php if (!$usuarioEsAutor): ?>
<div id="formularioCalificacion" aria-hidden="true">
    <h2>Asignar / Editar Calificación</h2>
    <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
        <label for="comentarioProf">Comentario:</label>
        <input type="text" id="comentarioProf" name="comentario_prof" placeholder="Comentario del asesor">
        
        <label for="calificacionProf">Calificación:</label>
        <input type="number" id="calificacionProf" name="calificacion_prof" min="0" max="100" placeholder="0-100">
    </div>

    <button type="button" id="botonCalificacion">Guardar Calificación</button>
</div>
<?php endif; ?>

                </form>
                <br>
            </div>
        </div>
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
                onChange: html => { 
                    const actividadField = document.getElementById('actividadField');
                    if (actividadField) actividadField.value = html; 
                },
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
            // actualizar selección visual e inputs
            const idBloqueInput = document.getElementById('idBloqueSeleccionado');
            if (idBloqueInput) idBloqueInput.value = idBloque;
            const nombreSpan = document.getElementById('nombreBloqueActual');
            if (nombreSpan) nombreSpan.textContent = nombreBloque;

            document.querySelectorAll('.botonBloque').forEach(b => b.classList.remove('seleccionado'));
            const boton = document.getElementById('bloque' + idBloque);
            if (boton) boton.classList.add('seleccionado');

            // Referencias seguras
            const pellContent = document.querySelector('.pell-content');
            const actividadField = document.getElementById('actividadField');
            const formCal = document.getElementById('formularioCalificacion');
            const btnCal = document.getElementById('botonCalificacion');
            const comentarioProf = document.getElementById('comentarioProf');
            const calificacionProf = document.getElementById('calificacionProf');

            // limpiar editor mientras carga
            if (pellContent) pellContent.innerHTML = "";
            if (actividadField) actividadField.value = "";

            // Traer avance
            const xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if(this.readyState===4 && this.status===200){
                    const resp = this.responseText.trim();
                    if (pellContent) pellContent.innerHTML = resp;
                    if (actividadField) actividadField.value = resp;

                    // mostrar/ocultar el formulario de calificación según existencia de contenido
                    // Solo mostrar formulario si existe (o sea, si NO es autor)
if (formCal) {
    if (resp.length > 0) {
        formCal.style.display = 'block';
        formCal.setAttribute('aria-hidden', 'false');
    } else {
        formCal.style.display = 'none';
        formCal.setAttribute('aria-hidden', 'true');
    }
}
                }
            };
            xhttp.open("GET", `../CONTROLADOR/obtener_info_bloque.php?id_bloque=${idBloque}&id_proyecto=${idProyecto}`, true);
            xhttp.send();

            // Traer calificación
            const xhttpCal = new XMLHttpRequest();
            xhttpCal.onreadystatechange = function(){
                if(this.readyState===4 && this.status===200){
                    try {
                        const data = JSON.parse(this.responseText);
                        // pintar datos
                        const calDiv = document.getElementById('calificacionProyecto');
                        const comDiv = document.getElementById('comentariosProyecto');
                        const fechaDiv = document.getElementById('fechaCalificacionProyecto');
                        if (calDiv) calDiv.innerText = " " + (data.calificacion ?? '');
                        if (comDiv) comDiv.innerText = " " + (data.comentarios ?? '');
                        if (fechaDiv) fechaDiv.innerText = " " + (data.fecha_calificacion ?? '');

                        // rellenar inputs del formulario del profesor (si existen)
                        if (comentarioProf) comentarioProf.value = data.comentarios ?? '';
                        if (calificacionProf) calificacionProf.value = (data.calificacion ?? '');

                        // marcar visual del botón (si existe) de forma segura
                        if (btnCal) {
                            if (data.calificacion !== null && data.calificacion !== '') btnCal.classList.add('con-contenido');
                            else btnCal.classList.remove('con-contenido');
                        }
                    } catch (e) {
                        console.error('Error parseando JSON de calificación:', e, this.responseText);
                    }
                }
            };
            xhttpCal.open("GET", `../CONTROLADOR/obtener_calificacion_proyecto.php?id_proyecto=${idProyecto}&id_bloque=${idBloque}`, true);
            xhttpCal.send();
        }

        // Validación de formulario
        function validarFormulario(){
            const idBloqueInput = document.getElementById('idBloqueSeleccionado');
            if(!idBloqueInput || !idBloqueInput.value){
                alert('Selecciona primero un bloque del proyecto.');
                return false;
            }
            return true;
        }

        // Botón de guardar calificación (profesor) -> ejemplo: envía por AJAX o podrías integrarlo en el form principal
        document.addEventListener('click', function(e){
            if (e.target && e.target.id === 'botonCalificacion') {
                // Lee valores y haz el envío por AJAX (o submit de formulario secundario)
                const idBloque = document.getElementById('idBloqueSeleccionado')?.value;
                const comentario = document.getElementById('comentarioProf')?.value ?? '';
                const cal = document.getElementById('calificacionProf')?.value ?? '';

                if (!idBloque) {
                    alert('Selecciona un bloque antes de asignar calificación.');
                    return;
                }

                // Envío por AJAX al controlador que guarda la calificación (ajusta la ruta si es otra)
                const xhr = new XMLHttpRequest();
                xhr.open('POST', '../CONTROLADOR/registrar_calificacion.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4) {
                        if (xhr.status === 200) {
                            alert('Calificación guardada.');
                            // refrescar la calificación visible
                            seleccionarBloque(idBloque, <?= $id_proyecto ?>, document.getElementById('nombreBloqueActual')?.textContent ?? '');
                        } else {
                            alert('Error guardando la calificación.');
                        }
                    }
                };
                const params = `id_proyecto=${encodeURIComponent(<?= $id_proyecto ?>)}&id_bloque=${encodeURIComponent(idBloque)}&comentario=${encodeURIComponent(comentario)}&calificacion=${encodeURIComponent(cal)}`;
                xhr.send(params);
            }
        });
    </script>
</body>
</html>
