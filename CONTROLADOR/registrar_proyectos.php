<?php
session_start();
if (isset($_SESSION['id_usuario'])) {
    $id_usuario = $_SESSION['id_usuario'];
    $nombre_proyecto = strtoupper($_POST['nombre_proyecto']);
    $descripcion_proyecto = strtoupper($_POST['descripcion_proyecto']);
    $modalidad = $_POST['modalidad'];
	$tipo_proyecto = strtoupper($_POST['tipo_proyecto']);
    $categoria = $_POST['categoria'];
    $linea_investigacion = $_POST['linea_investigacion'];

    include_once("../MODELO/registrar_proyectos.php");

    $resultado = registrarProyecto($id_usuario, $nombre_proyecto, $descripcion_proyecto, $modalidad, $tipo_proyecto, $categoria, $linea_investigacion);

    if ($resultado) {
        if ($categoria == 'ALUMNO') {
            header("Location: ../VISTA/vista_proyecto_admin.php");
            exit;
        } elseif ($categoria == 'PROFESOR') {
            header("Location: ../VISTA/vista_proyecto_profesores.php");
            exit;
        } else {
            echo "Categoría no válida.";
            exit;
        }
    } else {
        echo "Error al registrar el proyecto.";
        exit;
    }
} else {
    echo "Usuario no autenticado.";
    exit;
}
?>