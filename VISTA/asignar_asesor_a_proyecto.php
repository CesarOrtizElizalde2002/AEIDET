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

include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_local.php');
require_once '../MODELO/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles del Proyecto</title>
    <link rel="stylesheet" href="../ESTILO/detalles_proyectos.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        h1 {
            text-align: center;
            margin-bottom: 25px;
        }

        .contenedor-proyecto {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .detalle-proyecto {
            margin-bottom: 15px;
        }

        .detalle-proyecto strong {
            display: block;
            color: #333;
            margin-bottom: 5px;
        }

        .valor-detalle-proyecto {
            padding: 8px 12px;
            background: #f8f9fa;
            border-radius: 6px;
        }

        .acciones-proyecto {
            margin-top: 25px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
        }

        .btn-pequeno {
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.95em;
            font-weight: bold;
            transition: all 0.2s ease-in-out;
            display: inline-block;
            text-align: center;
            min-width: 150px;
        }

        .btn-pequeno:hover {
            transform: translateY(-2px);
        }

        .btn-modificar { background-color: #007bff; color: white; }
        .btn-cargar-imagen { background-color: #28a745; color: white; }
        .btn-eliminar { background-color: #dc3545; color: white; }
        .btn-metodologico { background-color: #6f42c1; color: white; }
        .btn-tecnico { background-color: #fd7e14; color: white; }

        @media (max-width: 600px) {
            .acciones-proyecto { flex-direction: column; align-items: center; }
            .btn-pequeno { min-width: 80%; }
        }
    </style>
</head>
<body>
    <br><br><br><br><br>
    <h1>Detalles del Proyecto</h1>

    <div class="contenedor-proyecto">
        <?php
        include '../CONTROLADOR/mostrar_proyectos.php';
        $id_proyecto = $_GET['id_proyecto'] ?? null;

        if ($id_proyecto) {
            $proyecto = obtenerProyectoPorId($id_proyecto);

            if ($proyecto) {
                echo "<div class='proyecto'>
                        <div class='detalle-proyecto'>
                            <strong>Nombre del Proyecto:</strong>
                            <div class='valor-detalle-proyecto'>" . htmlspecialchars($proyecto['nombre_proyecto']) . "</div>
                        </div>
                        <div class='detalle-proyecto'>
                            <strong>Modalidad:</strong>
                            <div class='valor-detalle-proyecto'>" . htmlspecialchars($proyecto['modalidad']) . "</div>
                        </div>
                        <div class='detalle-proyecto'>
                            <strong>Categoría:</strong>
                            <div class='valor-detalle-proyecto'>" . htmlspecialchars($proyecto['categoria']) . "</div>
                        </div>
                        <div class='detalle-proyecto'>
                            <strong>Línea de Investigación:</strong>
                            <div class='valor-detalle-proyecto'>" . htmlspecialchars($proyecto['linea_investigacion']) . "</div>
                        </div>
                        <div class='detalle-proyecto'>
                            <strong>Descripción:</strong>
                            <div class='valor-detalle-proyecto'>" . htmlspecialchars($proyecto['descripcion_proyecto']) . "</div>
                        </div>
                        <div class='detalle-proyecto'>
                            <strong>Fecha de Creación:</strong>
                            <div class='valor-detalle-proyecto'>" . htmlspecialchars($proyecto['fecha_proyecto']) . "</div>
                        </div>";

                if (!empty($proyecto['asesores'])) {
                    echo "<div class='detalle-proyecto'><strong>Asesor(es):</strong><div class='valor-detalle-proyecto'>";
                    foreach ($proyecto['asesores'] as $asesor) {
                        echo htmlspecialchars($asesor['nombre']." ".$asesor['apellido_paterno']." ".$asesor['apellido_materno'])."<br>";
                    }
                    echo "</div></div>";
                }

                if (!empty($proyecto['alumnos'])) {
                    echo "<div class='detalle-proyecto'><strong>Alumno(s):</strong><div class='valor-detalle-proyecto'>";
                    foreach ($proyecto['alumnos'] as $alumno) {
                        echo htmlspecialchars($alumno['nombre']." ".$alumno['apellido_paterno']." ".$alumno['apellido_materno'])."<br>";
                    }
                    echo "</div></div>";
                }
                ?>
                <div class="acciones-proyecto">
                    <a href="../VISTA/modificar/modificar_proyectos.php?id_proyecto=<?php echo $proyecto['id_proyecto']; ?>" class="btn-pequeno btn-modificar">Modificar</a>
                    <a href="../VISTA/registros/registrar_imagen_proyecto.php?id_proyecto=<?php echo $proyecto['id_proyecto']; ?>" class="btn-pequeno btn-cargar-imagen">Subir Imagen</a>
                    <a href="../VISTA/asignar_acesor_proyecto.php?id_proyecto=<?php echo $proyecto['id_proyecto']; ?>" class="btn-pequeno btn-cargar-imagen">Asesores en el proyecto</a>
                    <a href="../VISTA/asignar_asesor_metodologico.php?id_proyecto=<?php echo $proyecto['id_proyecto']; ?>" class="btn-pequeno btn-metodologico">Asesor Metodológico</a>
                    <a href="../VISTA/asignar_asesor_tecnico.php?id_proyecto=<?php echo $proyecto['id_proyecto']; ?>" class="btn-pequeno btn-tecnico">Asesor Técnico</a>
                    <a href="#" class="btn-pequeno btn-eliminar" onclick="confirmarEliminar(<?php echo $proyecto['id_proyecto']; ?>)">Eliminar</a>
                    <a href="#" class="btn-pequeno btn-eliminar" onclick="confirmarFinalizar(<?php echo $proyecto['id_proyecto']; ?>)">Terminar Proyecto</a>
                </div>
                <?php
            } else {
                echo "<div>No se encontró el proyecto.</div>";
            }
        } else {
            echo "<div>No se proporcionó un ID de proyecto válido.</div>";
        }
        ?>
    </div>

    <script>
        function confirmarEliminar(id_proyecto) {
            Swal.fire({
                title: '¿Eliminar este proyecto?',
                text: 'Una vez eliminado, no podrás deshacer esta acción.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `../MODELO/eliminar_proyecto.php?id_proyecto=${id_proyecto}`;
                }
            });
        }

        function confirmarFinalizar(id_proyecto) {
            Swal.fire({
                title: '¿Terminar este proyecto?',
                text: 'Una vez terminado, no podrás deshacer esta acción.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `../CONTROLADOR/finalizar_proyecto.php?id_proyecto=${id_proyecto}`;
                }
            });
        }
    </script>
</body>
</html>