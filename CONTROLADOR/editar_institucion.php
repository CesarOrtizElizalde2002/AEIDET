<?php
require_once("../MODELO/conexion.php");

if (!isset($_POST['cct'])) {
    echo "Error: Datos incompletos.";
    exit;
}

$cct            = mysqli_real_escape_string($conexion, $_POST['cct']);
$acronimo       = mysqli_real_escape_string($conexion, $_POST['acronimo']);
$nombre         = mysqli_real_escape_string($conexion, $_POST['nombre_Insti']);
$direccion      = mysqli_real_escape_string($conexion, $_POST['direccion']);
$telefono       = mysqli_real_escape_string($conexion, $_POST['telefono']);
$estado         = mysqli_real_escape_string($conexion, $_POST['estado']);

$sql = "UPDATE instituciones SET 
            acronimo = '$acronimo',
            nombre_Insti = '$nombre',
            direccion = '$direccion',
            telefono = '$telefono',
            estado = '$estado'
        WHERE cct = '$cct'";

if (mysqli_query($conexion, $sql)) {
    header("Location: ../VISTA/mostrar/mostrar_instituciones.php?edit=ok");
    exit;
} else {
    echo "Error al actualizar: " . mysqli_error($conexion);
}
