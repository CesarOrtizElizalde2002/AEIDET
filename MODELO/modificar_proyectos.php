<?php
        // Inicia la sesión antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
		include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_local.php');
		require_once '../MODELO/conexion.php';

if (isset($_POST['id_proyecto'], $_POST['nombre_proyecto'], $_POST['descripcion_proyecto'], $_POST['fase'], $_POST['modalidad'], $_POST['categoria'], $_POST['linea_investigacion'])) {
    $id_proyecto = $_POST['id_proyecto'];
    $nombre_proyecto = strtoupper($_POST['nombre_proyecto']);
    $descripcion_proyecto = strtoupper($_POST['descripcion_proyecto']);
    $modalidad = strtoupper($_POST['modalidad']);
    $categoria = strtoupper($_POST['categoria']);
    $linea_investigacion = strtoupper($_POST['linea_investigacion']);
		$fase = strtoupper($_POST['fase']);

    // Preparar la consulta para actualizar el proyecto
    $stmt = $conexion->prepare("UPDATE proyectos SET nombre_proyecto = ?, descripcion_proyecto = ?, fase = ?, modalidad = ?, categoria = ?, linea_investigacion = ? WHERE id_proyecto = ?");
    // "sssssi" corresponde a string, string, string, string, string, integer
    $stmt->bind_param("ssssssi", $nombre_proyecto, $descripcion_proyecto, $fase, $modalidad, $categoria, $linea_investigacion, $id_proyecto);

    // Ejecutar la actualización
    if ($stmt->execute()) {
        // Obtener el id_proyecto actualizado
        $id_proyecto_actualizado = $id_proyecto;

        // Cerrar la sentencia
        $stmt->close();

        // Redirigir según la categoría del proyecto
        if ($categoria === "ALUMNO") {
            // Redirigir a la página mostrar_proyectos.php si la categoría es "ALUMNO"
            header("Location: ../VISTA/mostrar/mostrar_proyectos.php?id_proyecto=" . $id_proyecto_actualizado);
        } elseif ($categoria === "PROFESOR") {
            // Redirigir a la página asignar_asesor_a_proyecto.php si la categoría es "PROFESOR"
            header("Location: ../VISTA/asignar_asesor_a_proyecto.php?id_proyecto=" . $id_proyecto_actualizado);
        }
        exit();
    } else {
        // Corrección para proporcionar retroalimentación adecuada en caso de error
        echo "<script>alert('Error al actualizar el proyecto.'); window.location.href='../VISTA/editar_proyecto.php?id_proyecto=" . $id_proyecto . "';</script>";
    }

    // Cerrar la conexión
    $conexion->close();
} else {
    echo "Datos insuficientes para la actualización.";
}
?>

?>
