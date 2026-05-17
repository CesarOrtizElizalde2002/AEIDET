<!DOCTYPE html>
<html lang="es">
 <?php
include_once("../VISTA/encabezado_pie_profesor.php");
?>
<head>
    <meta charset="UTF-8">
    <title>Detalles del Proyecto</title>
    <link rel="stylesheet" href="../ESTILO/detalles_proyectos.css">
</head>
<body>
    <br><br><br><br><br>
    <h1>DETALLES DEL PROYECTO</h1>
    <BR>
    <div class="contenedor-proyecto">
        <?php
        include '../CONTROLADOR/mostrar_proyectos.php';
      
       

        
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
                         </div>";

                  // Asesores
                if (!empty($proyecto['asesores'])) {
                    echo "<div class='detalle-proyecto'><strong>Asesor(es) a Cargo:</strong><div class='valor-detalle-proyecto'>";
                    foreach ($proyecto['asesores'] as $asesor) {
                        echo htmlspecialchars($asesor['nombre']." ".$asesor['apellido_paterno']." ".$asesor['apellido_materno'])."<br>";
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
                            <a href='../VISTA/modificar_proyectos.php?id_proyecto=".$proyecto['id_proyecto']."' class='btn-pequeno btn-modificar'>MODIFICAR</a>
                            
                            <a href='../MODELO/eliminar_proyecto.php?id_proyecto=".$proyecto['id_proyecto']."' class='btn-pequeno btn-eliminar' onclick='return confirm(\"¿Estás seguro de que deseas eliminar este proyecto?\");'>ELIMINAR</a>

                            <a href='../VISTA/registrar_imagen_proyecto.php?id_proyecto=".$proyecto['id_proyecto']."' class='btn-pequeno btn-modificar'>SUBIR IMAGEN</a>

                            <a href='../VISTA/asignar_acesor_proyecto.php?id_proyecto=".$proyecto['id_proyecto']."' class='btn-pequeno btn-cargar-imagen'>ASIGNAR ASESOR</a>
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
