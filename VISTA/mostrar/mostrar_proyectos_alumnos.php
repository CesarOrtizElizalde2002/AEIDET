<?php
// Inicia la sesión antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}

require_once '../../CONTROLADOR/mostrar_proyectos_alumnos.php';
$id_usuario = $_SESSION['id_usuario'];
$proyectos = obtenerProyectosPorIdUsuario($id_usuario);
?>
<!DOCTYPE html>
<html lang="es">
<?php include_once("../encabezados/encabezado_pie_alumnos.php"); ?>
<head>
    <meta charset="UTF-8">
    <title>Proyectos Alidet categoría alumno</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_mostrar_proyectos_profe_alumnoss.css">
    <style>
    .contenedor-proyectos {
        display: flex;
        flex-direction: column;
        gap: 30px;
        margin-top: 10px;
        align-items: center;
    }
    .proyecto {
        display: flex;
        flex-direction: row;
        background: #fff;
        border-radius: 12px;
        width: 100%;
        max-width: 1200px;
        box-shadow: 0 4px 12px #691c32;
        overflow: hidden;
    }
    /* 🔑 Imagen más grande */
    .imagen-proyecto {
        flex: 3.5; /* antes era 1, ahora ocupa más espacio */
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px; /* más padding para resaltar */
    }
    .imagen-proyecto img {
        width: 100%;   /* ocupa todo el ancho disponible */
        height: auto;  /* mantiene proporción */
        border-radius: 10px;
    }
    .contenido-proyecto {
        flex: 2;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 15px;
    }
    .detalle-proyecto strong {
        color: #691c32;
    }
    .valor-detalle-proyecto {
        margin-bottom: 12px;
        font-size: 15px;
        color: #333;
    }
    .acciones-proyecto {
        margin-top: 25px;
        display: flex;
        gap: 12px;
    }
    .btn-pequeno {
        flex: 1;
        text-align: center;
        padding: 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
    }
    .btn-cargar-imagen { background: #691c32; color: #fff; }
    .btn-eliminar { background: #691c32; color: #fff; }
    .btn-bitacora { background: #691c32; color: #fff; }
</style>
</head>
<body>
<button onclick="history.back()" style="margin:15px;" class="btn-pequeno btn-bitacora">⬅️ Regresar</button>
<br><br><br><br>
<h2 style="text-align:center; color:#bc955c;">Proyecto Alidet Categoría "ALUMNO"</h2>

<div class="contenedor-proyectos">
    <?php
    if (count($proyectos) > 0) {
        foreach ($proyectos as $proyecto) {
            $srcImagen = !empty($proyecto['imagen']) 
                ? "data:image/jpg;base64," . base64_encode($proyecto['imagen']) 
                : '../IMAGENES/prueba_1.png';

            echo "<div class='proyecto'>
                    <div class='imagen-proyecto'>
                        <img src='" . $srcImagen . "' alt='Imagen del proyecto'>
                    </div>
                    <div class='contenido-proyecto'>
                        <div>
                            <div class='detalle-proyecto'>
                                <strong>NOMBRE DEL PROYECTO:</strong>
                                <div class='valor-detalle-proyecto'>".$proyecto['nombre_proyecto']."</div>
                                <strong>MODALIDAD:</strong>
                                <div class='valor-detalle-proyecto'>".$proyecto['modalidad']."</div>
                                <strong>CATEGORÍA:</strong>
                                <div class='valor-detalle-proyecto'>".$proyecto['categoria']."</div>
                                <strong>LÍNEA DE INVESTIGACIÓN:</strong>
                                <div class='valor-detalle-proyecto'>".$proyecto['linea_investigacion']."</div>
                                <strong>DESCRIPCIÓN:</strong>
                                <div class='valor-detalle-proyecto'>".$proyecto['descripcion_proyecto']."</div>
                            </div>";

            if (!empty($proyecto['alumnos'])) {
                echo "<div class='detalle-proyecto'>
                        <strong>Alumno(s) Del Proyecto:</strong>
                        <div class='valor-detalle-proyecto'>";
                foreach ($proyecto['alumnos'] as $alumno) {
                    echo htmlspecialchars($alumno['nombre'] . " " . $alumno['apellido_paterno'] . " " . $alumno['apellido_materno']) . "<br>";
                }
                echo "</div></div>";
            }

            echo "      </div>
                        <div class='acciones-proyecto'>
                            <a href='../asignar_info_bloque.php?id_proyecto=".$proyecto['id_proyecto']."' class='btn-pequeno btn-cargar-imagen'>Avance del Proyecto</a>
                            <a href='../../CONTROLADOR/descargar_pdf.php?id_proyecto=".$proyecto['id_proyecto']."' class='btn-pequeno btn-eliminar'>Descargar Documento</a>
                            <a href='../../CONTROLADOR/descargar_pdf_bitacora.php?id_proyecto=".$proyecto['id_proyecto']."' class='btn-pequeno btn-bitacora'>Descargar Bitácora</a>
                        </div>
                    </div>
                  </div>";
        }
    } else {
        echo "<div style='text-align:center; color:#856404; background:#fff3cd; padding:15px; border-radius:8px; width:80%; margin:auto;'>No se encontraron proyectos</div>";
    }
    ?>
</div>
<br><br><br><br><br>
</body>
</html>