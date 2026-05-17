<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../MODELO/conexion.php';

$id_usuario = $_GET['id_usuario'] ?? null;
$id_proyecto = $_GET['id_proyecto'] ?? null;
$tipo = $_GET['tipo'] ?? null;

if (!$id_usuario || !$id_proyecto || !$tipo) {
    echo "<p style='color:red;'>Parámetros incompletos.</p>";
    exit();
}

// Actualizar estado solo de la asignación indicada
$stmt = $conexion->prepare("
    UPDATE participante_proyectos 
    SET estado = 'FINALIZADO' 
    WHERE id_usuario = ? 
      AND id_proyecto = ? 
      AND tipo_asignacion = ? 
      AND estado = 'ACTIVO'
");
$stmt->bind_param("iis", $id_usuario, $id_proyecto, $tipo);

if ($stmt->execute()) {
    $stmt->close();
    echo "<script>
            alert('Asignación de asesor ($tipo) removida correctamente.');
            window.history.back(); // 🔎 vuelve a la página anterior
          </script>";
} else {
    echo "<p style='color:red;'>Error al remover el asesor.</p>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Remover Asesor</title>
    <link rel="stylesheet" href="../ESTILO/detalles_proyectos.css">
</head>
<body>
    <!-- contenido -->
</body>
</html>