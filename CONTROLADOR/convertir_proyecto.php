<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

// Validar sesión
if (!isset($_SESSION['id_usuario']) || !isset($_SESSION['rol'])) {
    echo json_encode(["mensaje" => "Sesión inválida"]);
    exit;
}

$idProyecto  = $_POST['id_proyecto'] ?? null;
$faseDestino = $_POST['fase'] ?? null;

if (!$idProyecto || !$faseDestino) {
    echo json_encode(["mensaje" => "Datos incompletos"]);
    exit;
}

$sql = "";
// Validar permisos según rol y fase destino
if ($_SESSION['rol'] == 6 && $faseDestino === 'NACIONAL') {
    // Presidente AEIDET: de ESTATAL a NACIONAL
    $sql = "UPDATE proyectos SET fase = 'NACIONAL' WHERE id_proyecto = ? AND fase = 'ESTATAL'";
} elseif ($_SESSION['rol'] == 8 && $faseDestino === 'ESTATAL') {
    // Presidente ALIDET: de LOCAL a ESTATAL
    $sql = "UPDATE proyectos SET fase = 'ESTATAL' WHERE id_proyecto = ? AND fase = 'LOCAL'";
} else {
    echo json_encode(["mensaje" => "No tienes permiso para esta acción"]);
    exit;
}

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idProyecto);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode(["mensaje" => "Proyecto convertido a ".$faseDestino." correctamente"]);
} else {
    echo json_encode(["mensaje" => "No se pudo convertir el proyecto"]);
}

$stmt->close();
