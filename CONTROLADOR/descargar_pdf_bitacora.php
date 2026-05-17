<?php
require_once '../MODELO/conexion.php';  // Incluye tu script de conexión
require_once '../MODELO/descargar_pdf_bitacora.php';

session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

$idProyecto = isset($_GET['id_proyecto']) ? intval($_GET['id_proyecto']) : die("ID de proyecto no proporcionado.");

$bitacoraPDF = new BitacoraPDF($conexion);  // Utiliza la conexión ya creada
$pdfPath = $bitacoraPDF->generarPDF($idProyecto);

// Establecer la cabecera para mostrar el PDF en el navegador
header('Content-Type: application/pdf');
header('Content-Length: ' . filesize($pdfPath));

// Leer el PDF y mostrarlo en el navegador
readfile($pdfPath);
?>
