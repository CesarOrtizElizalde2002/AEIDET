<?php
require_once("../MODELO/conexion.php");

if (!isset($_GET['cct'])) {
    echo "Error: No se especificó la institución.";
    exit;
}

$cct = mysqli_real_escape_string($conexion, $_GET['cct']);

$sql = "UPDATE instituciones SET estado = 'inactiva' WHERE cct = '$cct'";

if (mysqli_query($conexion, $sql)) {
    header("Location: ../VISTA/mostrar/mostrar_instituciones.php?delete=ok");
    exit;
} else {
    echo "Error al desactivar institución: " . mysqli_error($conexion);
}
