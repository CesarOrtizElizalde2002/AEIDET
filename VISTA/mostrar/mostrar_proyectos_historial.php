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
    <title>Detalles del Proyecto</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_mostrar_detalles_historial.css">
</head>
<body>
    <br><br><br><br>
    <h2>'PROYECTO FINALIZADO'</h2>
    
    <div class="contenedor-proyecto">
        <?php
        include_once($_SERVER['DOCUMENT_ROOT'].'/cet/CONTROLADOR/mostrar_proyectos_al_historial.php');
        // Obtener el id_proyecto desde el URL
        $idProyecto = $_GET['id_proyecto'] ?? null;

        // Verificar si el id_proyecto es válido y existe en la lista de proyectos
        if ($idProyecto) {
            $proyecto = obtenerProyectoPorId($idProyecto);

            if ($proyecto) {
                echo "<div class='proyecto'>
                        <div class='detalle-proyecto'>
                            <strong>Nombre del Proyecto:</strong>
                            <div class='valor-detalle-proyecto'>".$proyecto['nombre_proyecto']."</div>
                        </div>
                        
                        <div class='detalle-proyecto'>
                            <strong>Modalidad:</strong>
                            <div class='valor-detalle-proyecto'>".$proyecto['modalidad']."</div>
                            <div class='detalle-proyecto'>
                            <strong>Categoria:</strong>
                            <div class='valor-detalle-proyecto'>".$proyecto['categoria']."</div>
                        </div>
                        <div class='detalle-proyecto'>
                            <strong>Linea De Investigacion:</strong>
                            <div class='valor-detalle-proyecto'>".$proyecto['linea_investigacion']."</div>
                        </div>
                        <div class='detalle-proyecto'>
                            <strong>Descripción:</strong>
                            <div class='valor-detalle-proyecto'>".$proyecto['descripcion_proyecto']."</div>
                        </div>
                        </div>
                        <div class='detalle-proyecto'>
                            <strong>Fecha de Creación:</strong>
                            <div class='valor-detalle-proyecto'>".$proyecto['fecha_proyecto']."</div>

                            <div class='detalle-proyecto'>
                            <strong>Fecha de Termino:</strong>
                            <div class='valor-detalle-proyecto'>".$proyecto['fecha_termino']."</div>
                         </div>";

                  // Asesores
                if (!empty($proyecto['asesores'])) {
                    echo "<div class='detalle-proyecto'><strong>Asesor(es) a Cargo:</strong><div class='valor-detalle-proyecto'>";
                    foreach ($proyecto['asesores'] as $asesor) {
                        echo htmlspecialchars($asesor['nombre']." ".$asesor['apellido_paterno']." ".$asesor['apellido_materno'])."<br>";
                    }
                    echo "</div></div>";
                }

                // Docentes
                if (!empty($proyecto['docentes'])) {
                    echo "<div class='detalle-proyecto'><strong>Docente(s) Del Proyecto:</strong><div class='valor-detalle-proyecto'>";
                    foreach ($proyecto['docentes'] as $docente) {
                        echo htmlspecialchars($docente['nombre']." ".$docente['apellido_paterno']." ".$docente['apellido_materno'])."<br>";
                    }
                    echo "</div></div>";
                }

                // Alumnos
                if (!empty($proyecto['alumnos'])) {
                    echo "<div class='detalle-proyecto'><strong>Alumno(s) Del Proyecto:</strong><div class='valor-detalle-proyecto'>";
                    foreach ($proyecto['alumnos'] as $alumno) {
                        echo htmlspecialchars($alumno['nombre']." ".$alumno['apellido_paterno']." ".$alumno['apellido_materno'])."<br>";
                    }
                    echo "</div></div>";
                }

                echo " <div class='detalle-proyecto'>
                            
                            <a href='../../MODELO/eliminar_proyecto_historial.php?id_proyecto=".$proyecto['id_proyecto']."' class='btn-pequeno btn-eliminar' onclick='return confirm(\"¿Estás seguro de que deseas eliminar este proyecto?\");'>BORRAR PROYECTO</a>

                            <a href='../../CONTROLADOR/descargar_pdf_historial.php?id_proyecto=".$proyecto['id_proyecto']."' class='btn-pequeno btn-eliminar'>DESCARGAR PROYECTO</a>

                          <a href='../../CONTROLADOR/descargar_pdf_bitacora.php?id_proyecto=".$proyecto['id_proyecto']."' class='btn-pequeno btn-eliminar'>DESCARGAR BITACORA</a><br>
                            
                             
                        </div>
                </div>";
            } else {
                echo "<div>No se encontró el proyecto</div>";
            }
        } else {
            echo "<div>No se proporcionó un ID de proyecto válido</div>";
        }
        ?>
    </div>
    <br><br><br><br><br>
</body>
</html>
