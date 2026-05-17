<?php
session_start();
include_once("../MODELO/conexion.php");

// Obtener el ID del proyecto desde la URL
$id_proyecto = $_GET['id_proyecto'] ?? '';

if (!$id_proyecto) {
    echo "No se proporcionó un ID de proyecto válido.";
    exit;
}

// 1️⃣ Obtener el proyecto original
$sql_select = "SELECT * FROM proyectos WHERE id_proyecto = ?";
$stmt_select = mysqli_prepare($conexion, $sql_select);
mysqli_stmt_bind_param($stmt_select, "i", $id_proyecto);
mysqli_stmt_execute($stmt_select);
$result = mysqli_stmt_get_result($stmt_select);
$proyecto = mysqli_fetch_assoc($result);

if (!$proyecto) {
    echo "No se encontró el proyecto.";
    exit;
}

// 2️⃣ Respaldar actividades
$sql_backup_actividades = "
    INSERT INTO historial_actividades_proyectos (id_proyecto, id_bloque, actividad, fecha_actividad)
    SELECT ?, id_bloque, actividad, fecha_actividad
    FROM actividades_proyectos
    WHERE id_proyecto = ?
";
$stmt_backup_actividades = mysqli_prepare($conexion, $sql_backup_actividades);
mysqli_stmt_bind_param($stmt_backup_actividades, "ii", $id_proyecto, $id_proyecto);
mysqli_stmt_execute($stmt_backup_actividades);
mysqli_stmt_close($stmt_backup_actividades);

// 3️⃣ Respaldar calificaciones
$sql_backup_calificaciones = "
    INSERT INTO historial_calificacion_proyecto (id_proyecto, id_bloque, comentarios, calificacion, fecha_calificacion)
    SELECT ?, id_bloque, comentarios, calificacion, fecha_calificacion
    FROM calificacion_proyecto
    WHERE id_proyecto = ?
";
$stmt_backup_calificaciones = mysqli_prepare($conexion, $sql_backup_calificaciones);
mysqli_stmt_bind_param($stmt_backup_calificaciones, "ii", $id_proyecto, $id_proyecto);
mysqli_stmt_execute($stmt_backup_calificaciones);
mysqli_stmt_close($stmt_backup_calificaciones);

// 4️⃣ Respaldar participantes
$sql_backup_participantes = "
    INSERT INTO historial_participantes_proyectos (id_usuario, id_proyecto, tipo_asignacion, fecha)
    SELECT id_usuario, ?, tipo_asignacion, fecha
    FROM participante_proyectos
    WHERE id_proyecto = ?
";
$stmt_backup_participantes = mysqli_prepare($conexion, $sql_backup_participantes);
mysqli_stmt_bind_param($stmt_backup_participantes, "ii", $id_proyecto, $id_proyecto);
mysqli_stmt_execute($stmt_backup_participantes);
mysqli_stmt_close($stmt_backup_participantes);

// 5️⃣ Actualizar fecha de término del proyecto
$fecha_termino = date('Y-m-d H:i:s');
$sql_update_fecha = "UPDATE proyectos SET fecha_termino = ? WHERE id_proyecto = ?";
$stmt_update_fecha = mysqli_prepare($conexion, $sql_update_fecha);
mysqli_stmt_bind_param($stmt_update_fecha, "si", $fecha_termino, $id_proyecto);
mysqli_stmt_execute($stmt_update_fecha);
mysqli_stmt_close($stmt_update_fecha);

// 6️⃣ Actualizar estado de participantes en lugar de eliminarlos
$sql_update_participantes = "
    UPDATE participante_proyectos 
    SET estado = 'FINALIZADO' 
    WHERE id_proyecto = ?
";
$stmt_update_participantes = mysqli_prepare($conexion, $sql_update_participantes);
mysqli_stmt_bind_param($stmt_update_participantes, "i", $id_proyecto);
mysqli_stmt_execute($stmt_update_participantes);
mysqli_stmt_close($stmt_update_participantes);

// 7️⃣ Eliminar solo actividades y calificaciones originales
$tablas = ['actividades_proyectos', 'calificacion_proyecto'];
foreach ($tablas as $tabla) {
    $sql_delete = "DELETE FROM $tabla WHERE id_proyecto = ?";
    $stmt_delete = mysqli_prepare($conexion, $sql_delete);
    mysqli_stmt_bind_param($stmt_delete, "i", $id_proyecto);
    mysqli_stmt_execute($stmt_delete);
    mysqli_stmt_close($stmt_delete);
}

mysqli_stmt_close($stmt_select);
mysqli_close($conexion);

// Redirigir a la página de historial
header("Location: ../VISTA/historial_proyectos.php");
exit();
?>