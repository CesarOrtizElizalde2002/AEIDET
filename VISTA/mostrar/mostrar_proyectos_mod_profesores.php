<?php
// Inicia la sesión al inicio, antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario esté identificado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit();
}

include_once("../encabezados/encabezado_pie_profesor.php");
require_once '../../CONTROLADOR/mostrar_proy_mod_profesor.php';

$id_usuario = $_SESSION['id_usuario'];
$proyectos = obtenerProyectosPorIdUsuario($id_usuario);

// Separar proyectos por tipo de asignación
$proyectosAutor = [];
$proyectosMetodologico = [];
$proyectosTecnico = [];

foreach ($proyectos as $proyecto) {
    switch ($proyecto['tipo_asignacion']) {
        case 'AUTOR':
            $proyectosAutor[] = $proyecto;
            break;
        case 'METODOLOGICO':
            $proyectosMetodologico[] = $proyecto;
            break;
        case 'TECNICO':
            $proyectosTecnico[] = $proyecto;
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyectos de Emprendimiento Registrados en el Sistema</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_mostrar_proyectos_profe_alumnoss.css">
</head>
<body>
    <br><br><br><br>
    <h2>PROYECTOS DEL DOCENTE</h2>

    <!-- PROYECTOS COMO AUTOR -->
    <h3>Proyectos como Autor</h3>
    <div class="contenedor-proyectos">
        <?php if (count($proyectosAutor) > 0): ?>
            <?php foreach ($proyectosAutor as $proyecto):
                $srcImagen = !empty($proyecto['imagen']) 
                    ? "data:image/jpg;base64," . base64_encode($proyecto['imagen']) 
                    : '../../IMAGENES/prueba_3.png';
            ?>
            <div class='proyecto'>
                <div class='imagen-proyecto'>
                    <img src='<?= $srcImagen ?>'>
                </div>
                <div class='detalle-proyecto'>
                    <strong>Nombre del Proyecto:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['nombre_proyecto']) ?></div><br>

                    <strong>Tipo de Participación:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['tipo_asignacion']) ?></div><br>

                    <strong>Línea de Investigación:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['linea_investigacion']) ?></div><br>

                    <strong>Modalidad:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['modalidad']) ?></div><br>

                    <strong>Descripción:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['descripcion_proyecto']) ?></div>
                </div>

                <?php if (!empty($proyecto['docentes'])): ?>
                    <div class='detalle-proyecto'>
                        <strong>Docente(s) Del Proyecto:</strong>
                        <div class='valor-detalle-proyecto'>
                            <?php foreach ($proyecto['docentes'] as $docente): ?>
                                <?= htmlspecialchars($docente['nombre'] . " " . $docente['apellido_paterno'] . " " . $docente['apellido_materno']) ?><br>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class='detalle-proyecto'>
                    <br>
                    <a href='../asignar_info_bloque_profesor.php?id_proyecto=<?= $proyecto['id_proyecto'] ?>' class='btn-pequeno btn-cargar-imagen'>AVANCE DEL PROYECTO</a><br><br>
                    <a href='../../CONTROLADOR/descargar_pdf.php?id_proyecto=<?= $proyecto['id_proyecto'] ?>' class='btn-pequeno btn-eliminar'>DESCARGAR DOCUMENTO</a><br>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div>No se encontraron proyectos donde sea autor</div>
        <?php endif; ?>
    </div>

    <!-- PROYECTOS METODOLÓGICOS -->
    <h3>Proyectos como Asesor Metodológico de otros Docentes</h3>
    <div class="contenedor-proyectos">
        <?php if (count($proyectosMetodologico) > 0): ?>
            <?php foreach ($proyectosMetodologico as $proyecto):
                $srcImagen = !empty($proyecto['imagen']) 
                    ? "data:image/jpg;base64," . base64_encode($proyecto['imagen']) 
                    : '../../IMAGENES/prueba_3.png';
            ?>
            <div class='proyecto'>
                <div class='imagen-proyecto'>
                    <img src='<?= $srcImagen ?>'>
                </div>
                <div class='detalle-proyecto'>
                    <strong>Nombre del Proyecto:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['nombre_proyecto']) ?></div><br>

                    <strong>Tipo de Participación:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['tipo_asignacion']) ?></div><br>

                    <strong>Línea de Investigación:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['linea_investigacion']) ?></div><br>

                    <strong>Modalidad:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['modalidad']) ?></div><br>

                    <strong>Descripción:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['descripcion_proyecto']) ?></div>
                </div>

                <?php if (!empty($proyecto['docentes'])): ?>
                    <div class='detalle-proyecto'>
                        <strong>Docente(s) Del Proyecto:</strong>
                        <div class='valor-detalle-proyecto'>
                            <?php foreach ($proyecto['docentes'] as $docente): ?>
                                <?= htmlspecialchars($docente['nombre'] . " " . $docente['apellido_paterno'] . " " . $docente['apellido_materno']) ?><br>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class='detalle-proyecto'>
                    <br>
                    <a href='../asignar_info_bloque_profesor.php?id_proyecto=<?= $proyecto['id_proyecto'] ?>' class='btn-pequeno btn-cargar-imagen'>AVANCE DEL PROYECTO</a><br><br>
                    <a href='../../CONTROLADOR/descargar_pdf.php?id_proyecto=<?= $proyecto['id_proyecto'] ?>' class='btn-pequeno btn-eliminar'>DESCARGAR DOCUMENTO</a><br>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div>No se encontraron proyectos metodológicos de otros Docentes</div>
        <?php endif; ?>
    </div>

    <!-- PROYECTOS TÉCNICOS -->
    <h3>Proyectos como Asesor Técnico de otros Docentes</h3>
    <div class="contenedor-proyectos">
        <?php if (count($proyectosTecnico) > 0): ?>
            <?php foreach ($proyectosTecnico as $proyecto):
                $srcImagen = !empty($proyecto['imagen']) 
                    ? "data:image/jpg;base64," . base64_encode($proyecto['imagen']) 
                    : '../../IMAGENES/prueba_3.png';
            ?>
            <div class='proyecto'>
                <div class='imagen-proyecto'>
                    <img src='<?= $srcImagen ?>'>
                </div>
                <div class='detalle-proyecto'>
                    <strong>Nombre del Proyecto:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['nombre_proyecto']) ?></div><br>

                    <strong>Tipo de Participación:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['tipo_asignacion']) ?></div><br>

                    <strong>Línea de Investigación:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['linea_investigacion']) ?></div><br>

                    <strong>Modalidad:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['modalidad']) ?></div><br>

                    <strong>Descripción:</strong>
                    <div class='valor-detalle-proyecto'><?= htmlspecialchars($proyecto['descripcion_proyecto']) ?></div>
                </div>

                <?php if (!empty($proyecto['docentes'])): ?>
                    <div class='detalle-proyecto'>
                        <strong>Docente(s) Del Proyecto:</strong>
                        <div class='valor-detalle-proyecto'>
                            <?php foreach ($proyecto['docentes'] as $docente): ?>
                                <?= htmlspecialchars($docente['nombre'] . " " . $docente['apellido_paterno'] . " " . $docente['apellido_materno']) ?><br>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class='detalle-proyecto'>
                    <br>
                    <a href='../asignar_info_bloque_profesor.php?id_proyecto=<?= $proyecto['id_proyecto'] ?>' class='btn-pequeno btn-cargar-imagen'>AVANCE DEL PROYECTO</a><br><br>
                    <a href='../../CONTROLADOR/descargar_pdf.php?id_proyecto=<?= $proyecto['id_proyecto'] ?>' class='btn-pequeno btn-eliminar'>DESCARGAR DOCUMENTO</a><br>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div>No se encontraron proyectos técnicos de otros Docentes</div>
        <?php endif; ?>
    </div>

    <br><br><br>
</body>
</html>
