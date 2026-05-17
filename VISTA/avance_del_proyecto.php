<?php
// Inicia la sesión antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once("encabezados/encabezado_pie_profesor.php");
$id_proyecto = filter_input(INPUT_GET, 'id_proyecto', FILTER_SANITIZE_NUMBER_INT);
if (!isset($_SESSION['id_usuario'])) {
  header("Location: ../index.php");
  exit;
}
$id_usuario = $_SESSION['id_usuario'];
include_once("../MODELO/conexion.php");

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
  <title>Asignar Avance</title>
  <link rel="stylesheet" href="../ESTILO/estilo_avance_proyectos_emprendimientossss.css">

  <!-- Pell CSS y JS -->
  <link rel="stylesheet" href="https://unpkg.com/pell/dist/pell.css"/>
  <script src="https://unpkg.com/pell/dist/pell.min.js"></script>

  <style>
    /* Control del desplegable */
    .contenidoDesplegable {
      display: none;
      margin-top: 16px;
    }
    .contenidoDesplegable.activo {
      display: block;
	  border-bottom: 1px solid #ccc;
    }

    /* Layout: lista de bloques + editor */
    .botonesYFormulario {
      display: flex;
      gap: 16px;
    }
    .sidebar {
      flex: 0 0 250px;
      max-height: 500px;
      overflow-y: auto;
      border: 1px solid #ddd;
      padding: 8px;
      box-sizing: border-box;
    }
    .editor-container {
      flex: 1;
      display: flex;
      flex-direction: column;
    }
    .editor-wrapper {
    flex: 1;
    min-height: 500px;
    border: 10px solid #8a8a8a;
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
}
    /* Pell: toolbar y contenido */
    .pell-actionbar {
	display: none;
	background-color: #ffffff00;
	border-bottom: 0px solid rgba(10, 10, 10, 0.1);
	gap: 20px;
	justify-content: center;
	}
	.pell-button {
	display: flex;
    background-color: #5a5a5a;
    border: revert;
    cursor: crosshair;
    height: 50px;
    outline: 15px;
    width: 50px;
    vertical-align: top;
	gap: 20px;
}
    .pell-content {
      flex: 1;
      padding: 8px;
      overflow: auto;
      outline: none;
	font-size: 14px; 
	line-height: 1.6;
	font-family: 'Arial', sans-serif;
    }
	.barra-superior-editor {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 8px;
    background-color: #f0f0f0;
    font-size: 30px;
    border-bottom: 1px solid #ccc;
}

    /* Formulario de calificación */
    #formularioCalificacion {
      margin-top: 16px;
    }
    #botonCalificacion.con-contenido {
      background-color: #4caf50;
      color: white;
    }
  </style>
</head>
<body>
  <h2>Avance del Proyecto: <?= htmlspecialchars($nombre_proyecto) ?></h2>
  <h3>Modalidad: <?= htmlspecialchars($modalidad_proyecto) ?></h3>

  <button class="botonDesplegable">MOSTRAR AVANCES DEL PROYECTO PARA ASESORAR</button>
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
  $id           = htmlspecialchars($b['id_bloque']);
  $cal          = htmlspecialchars($b['calificacion']);
  $nombreBloqueJS = json_encode($b['bloque']);

  echo "<li>
        <button class='botonBloque' id='bloque{$id}'
                onclick='seleccionarBloque({$id}, {$id_proyecto}, {$nombreBloqueJS})'>
          ". htmlspecialchars($b['bloque']) ."<br>
          Calificación: {$cal}
        </button>
      </li>";
}
          } else {
            echo "<p>No hay bloques disponibles.</p>";
          }
          ?>
        </ul>
      </aside>

      <!-- Contenedor del editor y formulario -->
      <div class="editor-container">
        <form action="../CONTROLADOR/registrar_calificacion.php"
              method="POST"
              onsubmit="return validarFormulario()">
          <input type="hidden" name="id_proyecto"    value="<?= $id_proyecto ?>">
          <input type="hidden" id="idBloqueSeleccionado" name="id_bloque">
          <input type="hidden" id="actividadField"      name="actividad">

          <div class="editor-wrapper">
		  <div class="barra-superior-editor">
			<strong>Bloque actual:</strong> <span id="nombreBloqueActual">Ninguno</span>
			</div>
            <div id="pell-editor"></div>
          </div>

          <div id="formularioCalificacion" style="display: none;">
    <h2>ASIGNAR CALIFICACIÓN</h2>
    <div class="flex-container">
        <input 
            type="text" 
            name="comentario"   
            placeholder="Comentario" 
            required
        >

        <!-- Calificación solo de 0 a 10 y bloqueada -->
        <input 
            type="number" 
            name="calificacion" 
            placeholder="Calificación" 
            min="0" 
            max="10" 
            required
		>
    </div>

    <input type="submit" id="botonCalificacion" value="Guardar">
</div>

        </form>
      </div>

    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      // Toggle del panel desplegable
      const btnDesplegable = document.querySelector('.botonDesplegable');
      const panel           = document.querySelector('.contenidoDesplegable');
      btnDesplegable.addEventListener('click', () => {
        panel.classList.toggle('activo');
      });
	  

      // Inicializar Pell
      pell.init({
  element: document.getElementById('pell-editor'),
  onChange: html => {
    document.getElementById('actividadField').value = html;
  },
  actions: [
    'bold', 'italic', 'underline',
    'olist', 'ulist', 'link', 'image',
    {
      name: 'centrar',
      icon: '>A<',
      title: 'Centrar texto',
      result: () => document.execCommand('justifyCenter')
    },
    {
      name: 'aumentar',
      icon: 'A+',
      title: 'Aumentar tamaño',
      result: () => document.execCommand('fontSize', false, '5')
    },
    {
      name: 'reducir',
      icon: 'A−',
      title: 'Reducir tamaño',
      result: () => document.execCommand('fontSize', false, '2')
    }
  ]
});
const contenido = document.querySelector('.pell-content');
    if (contenido) {
        contenido.setAttribute('contenteditable', 'false');
        contenido.style.background = "#e9e9e9"; // Opcional: gris para indicar lectura
        contenido.style.cursor = "not-allowed";
    }

    });

    // Carga de bloque vía AJAX y despliegue de datos
    function seleccionarBloque(idBloque, idProyecto, nombreBloque) {
  document.getElementById('idBloqueSeleccionado').value = idBloque;
  document.getElementById('nombreBloqueActual').textContent = nombreBloque;

  document.querySelectorAll('.botonBloque')
          .forEach(b => b.classList.remove('seleccionado'));
  document.getElementById('bloque' + idBloque)
          .classList.add('seleccionado');

      const xhttp = new XMLHttpRequest();
      xhttp.onreadystatechange = function() {
        if (this.readyState === 4 && this.status === 200) {
          const resp   = this.responseText.trim();
          const formCal = document.getElementById('formularioCalificacion');
          const btnCal  = document.getElementById('botonCalificacion');

          // Asumimos HTML puro del avance
          document.querySelector('.pell-content').innerHTML = resp;
          document.getElementById('actividadField').value = resp;

          // Mostrar u ocultar formulario según contenido
          if (resp.length) {
            formCal.style.display = 'block';
            btnCal.classList.add('con-contenido');
          } else {
            formCal.style.display = 'none';
            btnCal.classList.remove('con-contenido');
          }
        }
      };
      xhttp.open(
        "GET",
        `../CONTROLADOR/obtener_info_bloque.php?id_bloque=${idBloque}&id_proyecto=${idProyecto}`,
        true
      );
      xhttp.send();
    }

    // Validación antes de enviar
    function validarFormulario() {
      if (!document.getElementById('idBloqueSeleccionado').value) {
        alert('Selecciona primero un bloque del proyecto.');
        return false;
      }
      return true;
    }
  </script>
</body>
</html>
