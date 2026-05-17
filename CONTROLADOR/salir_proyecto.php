
<?php
// CONTROLADOR salir_proyecto.php
session_start();
require_once '../MODELO/conexion.php';
require_once '../MODELO/salir_proyectos.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php?error=nosession");
    exit;
}

if (!isset($_GET['id_participante'])) {
    echo "Error: No se ha especificado un ID de proyecto.";
    exit;
    // O opcionalmente, redirigir a una página de error o de inicio:
    // header("Location: ../index.php?error=noprojectid");
    // exit;
}

$id_usuario = $_SESSION['id_usuario'];
$id_participante = $_GET['id_participante'];

salirProyecto($id_usuario, $id_participante);

?>
