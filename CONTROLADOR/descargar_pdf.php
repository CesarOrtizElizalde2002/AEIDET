<?php
require('../MODELO/conexion.php');
require('../MODELO/descargar_pdf.php');
require('../FPDF/fpdf.php');

$id_proyecto = $_GET['id_proyecto'] ?? '';

if (!$id_proyecto) {
    die("ID de proyecto no proporcionado.");
}

$modelo = new ActividadesProyectoModel($conexion);
$result = $modelo->obtenerActividadesPorProyecto($id_proyecto);

if ($result && $result->num_rows > 0) {
    // Agrupar actividades por bloque
    $bloques = [];
    while ($row = $result->fetch_assoc()) {
        $bloque = $row['bloque'];
        $actividad = utf8_decode(html_entity_decode(strip_tags($row['actividad'])));
        $bloques[$bloque][] = $actividad;
    }

    // Crear PDF
    $pdf = new FPDF();
    $pdf->SetAutoPageBreak(true, 25);
    $pdf->SetFont('Arial', '', 12);
    $lineHeight = 6;

    foreach ($bloques as $bloque => $actividades) {
        // Nueva página por bloque
        $pdf->AddPage();

        // Título del bloque
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->MultiCell(0, $lineHeight + 2, utf8_decode($bloque), 0, 'L');
        $pdf->Ln(5);

        // Contenido del bloque
        $pdf->SetFont('Arial', '', 12);
        foreach ($actividades as $actividad) {
            $pdf->MultiCell(0, $lineHeight, $actividad, 0, 'J');
            $pdf->Ln(4);
        }
    }

    // Mostrar PDF
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="informacion_bloques_proyecto_' . $id_proyecto . '.pdf"');
    $pdf->Output('I');
} else {
    echo "No se encontraron actividades para el proyecto con ID $id_proyecto.";
}
?>
