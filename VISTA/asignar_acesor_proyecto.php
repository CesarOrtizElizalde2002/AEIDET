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

// Obtener ID de proyecto
$id_proyecto = $_GET['id_proyecto'] ?? null;
if (!$id_proyecto) {
    echo "<p style='color:red;'>No se ha especificado un proyecto válido.</p>";
    exit();
}

// ✅ Obtener solo asesores activos asignados al proyecto
$sql = "
    SELECT u.id, u.nombre, u.apellido_paterno, u.apellido_materno, u.usuario, u.correo, pp.tipo_asignacion
    FROM participante_proyectos pp
    JOIN usuarios u ON pp.id_usuario = u.id
    WHERE pp.id_proyecto = ? 
      AND pp.tipo_asignacion IN ('METODOLOGICO', 'TECNICO')
      AND pp.estado = 'ACTIVO'
";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_proyecto);
$stmt->execute();
$result = $stmt->get_result();
$asesores = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asesores del Proyecto</title>
    <link rel="stylesheet" href="../ESTILO/estilo_mostrar_tablas_generaless.css">
</head>
<body>
    <br><br><br><br>
    <div style="padding: 20px;">
        <h2>Asesores asignados al proyecto</h2>

        <table id="asesoresTable">
            <thead>
                <tr>
                    <th>NOMBRE</th>
                    <th>APELLIDO PATERNO</th>
                    <th>APELLIDO MATERNO</th>
                    <th>USUARIO</th>
                    <th>CORREO</th>
                    <th>TIPO DE ASIGNACIÓN</th>
                    <th>ACCIÓN</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($asesores)): ?>
                    <?php foreach ($asesores as $asesor): ?>
                        <tr>
                            <td><?= htmlspecialchars($asesor['nombre']) ?></td>
                            <td><?= htmlspecialchars($asesor['apellido_paterno']) ?></td>
                            <td><?= htmlspecialchars($asesor['apellido_materno']) ?></td>
                            <td><?= htmlspecialchars($asesor['usuario']) ?></td>
                            <td><?= htmlspecialchars($asesor['correo']) ?></td>
                            <td><?= htmlspecialchars($asesor['tipo_asignacion']) ?></td>
                            <td>
							<a href="../VISTA/eliminar_asesor_proyecto.php?id_usuario=<?= $asesor['id'] ?>&id_proyecto=<?= $id_proyecto ?>&tipo=<?= $asesor['tipo_asignacion'] ?>"
							class="btn-pequeno btn-eliminar_asesor"
							onclick="return confirm('¿Estás seguro que deseas eliminar a este asesor del proyecto?');">
							Quitar
							</a>
						</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center;">No hay asesores asignados a este proyecto.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <br><br>
</body>
</html>