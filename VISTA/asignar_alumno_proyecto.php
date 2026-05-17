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

include_once("encabezados/encabezado_pie_profesor.php");
$id_proyecto = $_GET['id_proyecto'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Alumno a Proyecto</title>
    <link rel="stylesheet" href="../ESTILO/estilo_mostrar_tablas_generales.css">
</head>

<body>
    <br><br><br><br>
    <div style="padding: 15px;">
        <h2>ASIGNAR "ALUMNOS" AL PROYECTO </h2>

        <!-- Bloque de alertas -->
        <?php if (isset($_GET['mensaje'])): ?>
            <?php if ($_GET['mensaje'] == 'alumno_asignado'): ?>
                <div style="margin:10px; padding:10px; border:1px solid green; background:#d4edda; color:#155724;">
                    ✅ Alumno asignado correctamente.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <?php if ($_GET['error'] == 'alumnos_maximos_alcanzados'): ?>
                <div style="margin:10px; padding:10px; border:1px solid red; background:#f8d7da; color:#721c24;">
                    ⚠️ No se puede asignar: este proyecto ya tiene el máximo de 4 alumnos.
                </div>
            <?php elseif ($_GET['error'] == 'alumno_ya_asignado'): ?>
                <div style="margin:10px; padding:10px; border:1px solid orange; background:#fff3cd; color:#856404;">
                    ⚠️ No se puede asignar: el alumno ya está asignado a otro proyecto.
                </div>
            <?php elseif ($_GET['error'] == 'error_asignacion'): ?>
                <div style="margin:10px; padding:10px; border:1px solid red; background:#f8d7da; color:#721c24;">
                    ❌ Error al asignar alumno.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="contenedor-botones">
            <div class='btn-pequeno btn-registrar_alumnos'>
                <a href="registros/registrar_alumno.php?id_proyecto=<?php echo $id_proyecto; ?>">REGISTRAR ALUMNO</a>
            </div>
        </div>
        <br>

        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>APELLIDO PATERNO</th>
                    <th>APELLIDO MATERNO</th>
                    <th>CORREO</th>
                    <th>PROY ASIGNADO</th>
                    <th>ACCIÓN</th>
                </tr>
            </thead>
            <tbody>
            <?php
            include '../CONTROLADOR/asignar_alumno_proyecto.php';

            // 🔑 Obtener institución del usuario logueado
            $id_usuario_logeado = $_SESSION['id_usuario'];
            $sqlInst = "SELECT id_institucion FROM usuarios WHERE id = ?";
            $stmtInst = mysqli_prepare($conexion, $sqlInst);
            mysqli_stmt_bind_param($stmtInst, "i", $id_usuario_logeado);
            mysqli_stmt_execute($stmtInst);
            mysqli_stmt_bind_result($stmtInst, $id_institucion_usuario);
            mysqli_stmt_fetch($stmtInst);
            mysqli_stmt_close($stmtInst);

            // 🔑 Traer solo alumnos del mismo plantel
            $sql = "SELECT u.id, u.nombre, u.apellido_paterno, u.apellido_materno, u.usuario,
                           IF(pp.id_proyecto IS NOT NULL, '✔', '') as asignado
                    FROM usuarios u
                    LEFT JOIN participante_proyectos pp 
                           ON u.id = pp.id_usuario AND pp.id_proyecto = ?
                    WHERE u.id_rol = 3 
                      AND u.id_institucion = ?
                    GROUP BY u.id";

            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, "is", $id_proyecto, $id_institucion_usuario);
            mysqli_stmt_execute($stmt);
            $resultado = mysqli_stmt_get_result($stmt);

            while ($alumno = mysqli_fetch_assoc($resultado)) {
                echo "<tr>
                        <td>".$alumno['nombre']."</td>
                        <td>".$alumno['apellido_paterno']."</td>
                        <td>".$alumno['apellido_materno']."</td>
                        <td>".$alumno['usuario']."</td>
                        <td>ASIGNADO A: ".$alumno['asignado']."</td>
                        <td>
                            <a href='../CONTROLADOR/asignar_alumno_proyecto.php?id=".$alumno['id']."&id_proyecto=".$id_proyecto."' 
                               class='btn-pequeno btn-asignar_asesor' 
                               onclick='return confirm(\"¿Estás seguro que deseas asignar a este alumno?\");'>ASIGNAR</a>

                            <a href='../MODELO/eliminar_alumno_proyecto.php?id=".$alumno['id']."&id_proyecto=".$id_proyecto."' 
                               class='btn-pequeno btn-eliminar_asesor' 
                               onclick='return confirm(\"¿Estás seguro que deseas eliminar a este alumno del proyecto?\");'>SALIR PROYECTO</a>
                        </td>
                      </tr>";
            }
            mysqli_stmt_close($stmt);
            ?>
            </tbody>
        </table>
    </div>
    <br>
</body>
</html>