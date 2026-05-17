<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}

// Seleccionar header según rol
switch ($_SESSION['rol']) {
    case 4: // SUPER ADMIN
        include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_global.php');
        $esSuperAdmin = true;
        break;
    case 5: // VINCULADOR ESTATAL
        include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_vin_estatal.php');
        $esSuperAdmin = false;
        break;
    case 7: // VINCULADOR PTL
        include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_vin_plt.php');
        $esSuperAdmin = false;
        break;
    case 6: // PRES AEIDET (ajusta al valor real en tu BD)
        include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_pres_AEIDET.php');
        $esSuperAdmin = false;
        break;
    case 8: // PRES ALIDET (ajusta al valor real en tu BD)
        include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_pres_ALIDET.php');
        $esSuperAdmin = false;
        break;
    default:
        // ADMIN LOCAL u otros roles con institución
        include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_local.php');
        $esSuperAdmin = false;
        break;
}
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

        /* Contenedor de botones */
        .acciones-proyecto {
            margin-top: 25px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
        }

        /* Botones consistentes */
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

        .btn-modificar {
            background-color: #007bff;
            color: white;
        }

        .btn-cargar-imagen {
            background-color: #28a745;
            color: white;
        }

        .btn-eliminar {
            background-color: #dc3545;
            color: white;
        }

        .btn-metodologico {
            background-color: #6f42c1; /* morado */
            color: white;
        }

        .btn-tecnico {
            background-color: #fd7e14; /* naranja */
            color: white;
        }

        /* SweetAlert personalizado */
        .swal2-confirm {
            background-color: #4CAF50 !important;
            color: white !important;
            font-size: 1.1em !important;
            padding: 8px 16px !important;
            border-radius: 5px !important;
        }

        .swal2-cancel {
            background-color: #f44336 !important;
            color: white !important;
            font-size: 1.1em !important;
            padding: 8px 16px !important;
            border-radius: 5px !important;
        }

        @media (max-width: 600px) {
            .acciones-proyecto {
                flex-direction: column;
                align-items: center;
            }

            .btn-pequeno {
                min-width: 80%;
            }
        }
    </style>
</head>

<body>
    <br><br><br><br><br>
    <h1>Detalles del Proyecto (ALIDET)</h1>

    <div class="contenedor-proyecto">
<?php
include '../../CONTROLADOR/mostrar_proyectos.php';

$id_proyecto = $_GET['id_proyecto'] ?? null;

if ($id_proyecto) {
    $proyecto = obtenerProyectoPorId($id_proyecto);

    if ($proyecto):
?>
    <div class='proyecto'>
        <!-- Nombre del proyecto -->
        <div class='detalle-proyecto'>
            <strong>Nombre del Proyecto:</strong>
            <div class='valor-detalle-proyecto'><?php echo htmlspecialchars($proyecto['nombre_proyecto']); ?></div>
        </div>

        <!-- Imagen del proyecto -->
        <?php if (!empty($proyecto['imagen'])):
            $imagenBase64 = base64_encode($proyecto['imagen']);
            $tipoImagen = 'image/jpeg'; // Cambiar a 'image/png' si es necesario
        ?>
            <div class='detalle-proyecto'>
                <strong>Imagen del Proyecto:</strong>
                <div class='valor-detalle-proyecto' style='text-align:center;'>
                    <img src="data:<?php echo $tipoImagen; ?>;base64,<?php echo $imagenBase64; ?>" 
                         alt="Imagen del Proyecto" 
                         style="max-width:100%; height:auto; border-radius:8px;">
                </div>
            </div>
        <?php endif; ?>

        <!-- Modalidad -->
        <div class='detalle-proyecto'>
            <strong>Modalidad:</strong>
            <div class='valor-detalle-proyecto'><?php echo htmlspecialchars($proyecto['modalidad']); ?></div>
        </div>
		
		<!-- FASE-->
		<div class='detalle-proyecto'>
            <strong>Fase actual:</strong>
            <div class='valor-detalle-proyecto'><?php echo htmlspecialchars($proyecto['fase']); ?></div>
        </div>

        <!-- Categoría -->
        <div class='detalle-proyecto'>
            <strong>Categoría:</strong>
            <div class='valor-detalle-proyecto'><?php echo htmlspecialchars($proyecto['categoria']); ?></div>
        </div>

        <!-- Línea de investigación -->
        <div class='detalle-proyecto'>
            <strong>Línea de Investigación:</strong>
            <div class='valor-detalle-proyecto'><?php echo htmlspecialchars($proyecto['linea_investigacion']); ?></div>
        </div>

        <!-- Descripción -->
        <div class='detalle-proyecto'>
            <strong>Descripción:</strong>
            <div class='valor-detalle-proyecto'><?php echo htmlspecialchars($proyecto['descripcion_proyecto']); ?></div>
        </div>

        <!-- Fecha de creación -->
        <div class='detalle-proyecto'>
            <strong>Fecha de Creación:</strong>
            <div class='valor-detalle-proyecto'><?php echo htmlspecialchars($proyecto['fecha_proyecto']); ?></div>
        </div>

        <!-- Asesores -->
        <?php if (!empty($proyecto['asesores'])): ?>
            <div class='detalle-proyecto'>
                <strong>Asesor(es) a cargo:</strong>
                <div class='valor-detalle-proyecto'>
                    <?php foreach ($proyecto['asesores'] as $asesor):
                        echo htmlspecialchars($asesor['nombre'] . " " . $asesor['apellido_paterno'] . " " . $asesor['apellido_materno']) . "<br>";
                    endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Alumnos -->
        <?php if (!empty($proyecto['alumnos'])): ?>
            <div class='detalle-proyecto'>
                <strong>Alumno(s) del Proyecto:</strong>
                <div class='valor-detalle-proyecto'>
                    <?php foreach ($proyecto['alumnos'] as $alumno):
                        echo htmlspecialchars($alumno['nombre'] . " " . $alumno['apellido_paterno'] . " " . $alumno['apellido_materno']) . "<br>";
                    endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Botones de acción solo si no es superAdmin -->
        <!-- Botones de acción solo si no es superAdmin -->
			<?php if (!$esSuperAdmin): ?>
				<div class="acciones-proyecto">
					<a href="../modificar/modificar_proyectos.php?id_proyecto=<?php echo $proyecto['id_proyecto']; ?>" class="btn-pequeno btn-modificar">Modificar</a>
					<a href="../registros/registrar_imagen_proyecto.php?id_proyecto=<?php echo $proyecto['id_proyecto']; ?>" class="btn-pequeno btn-cargar-imagen">Subir Imagen</a>
					<a href="../asignar_acesor_proyecto.php?id_proyecto=<?php echo $proyecto['id_proyecto']; ?>" class="btn-pequeno btn-cargar-imagen">Asesores en el proyecto</a>
					<a href="../asignar_asesor_metodologico.php?id_proyecto=<?php echo $proyecto['id_proyecto']; ?>" class="btn-pequeno btn-metodologico">Asesor Metodológico</a>
					<a href="../asignar_asesor_tecnico.php?id_proyecto=<?php echo $proyecto['id_proyecto']; ?>" class="btn-pequeno btn-tecnico">Asesor Técnico</a>
					<a href="#" class="btn-pequeno btn-eliminar" onclick="confirmarEliminar(<?php echo $proyecto['id_proyecto']; ?>)">Eliminar</a>
					<a href="#" class="btn-pequeno btn-eliminar" onclick="confirmarFinalizar(<?php echo $proyecto['id_proyecto']; ?>)">Terminar Proyecto</a>

					<!-- NUEVO: Botón para asignar autor si es admin local y proyecto de categoría PROFESOR -->
					<?php if ($_SESSION['rol'] != 4 && $proyecto['categoria'] === 'PROFESOR'): ?>
						<a href="../asignar_autor_docente.php?id_proyecto=<?php echo $proyecto['id_proyecto']; ?>" class="btn-pequeno btn-cargar-imagen">Asignar Docente Autor</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>


    </div>

<?php
    else:
        echo "<div>No se encontró el proyecto.</div>";
    endif;
} else {
    echo "<div>No se proporcionó un ID de proyecto válido.</div>";
}
?>
</div>


    <script>
        function confirmarEliminar(id_proyecto) {
            Swal.fire({
                title: '¿Estás seguro de que deseas eliminar este proyecto?',
                text: 'Una vez eliminado, no podrás deshacer esta acción.',
                icon: 'question',
                width: '30%',
                showCancelButton: true,
                confirmButtonText: 'Sí',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `../../MODELO/eliminar_proyecto.php?id_proyecto=${id_proyecto}`;
                }
            });
        }

        function confirmarFinalizar(id_proyecto) {
            Swal.fire({
                title: '¿Estás seguro de que deseas terminar este proyecto?',
                text: 'Una vez terminado, no podrás deshacer esta acción.',
                icon: 'question',
                width: '30%',
                showCancelButton: true,
                confirmButtonText: 'Sí',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `../../CONTROLADOR/finalizar_proyecto.php?id_proyecto=${id_proyecto}`;
                }
            });
        }
    </script>

    <br><br><br><br><br>
</body>

</html>
