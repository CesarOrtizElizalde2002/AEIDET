<?php
require('../MODELO/conexion.php');
require('../MODELO/descargar_pdf_historial.php');
require('../TCPDF/tcpdf.php');

$id_proyecto = $_GET['id_proyecto'] ?? '';

if (!$id_proyecto) {
    die("ID de proyecto no proporcionado.");
}

$modelo = new ActividadesProyectoModel($conexion);
$result = $modelo->obtenerActividadesPorProyecto($id_proyecto);

if ($result && $result->num_rows > 0) {
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 12);
    $bottom_margin = 20; // Asumir un margen inferior de 20 mm

    $current_block = null;

    while ($row = $result->fetch_assoc()) {
        $bloqueText = utf8_decode($row['bloque']) . ":";
        $actividadText = utf8_decode(html_entity_decode(strip_tags($row['actividad'])));
        
        // Verifica si hay suficiente espacio para bloque y actividad en la misma página
        $start_y = $pdf->GetY();
        $requiredHeight = 0;

        // Calcula la altura necesaria para el bloque
        $pdf->SetFont('Arial', 'B', 12);
        $requiredHeight += $pdf->GetStringWidth($bloqueText) / $pdf->GetPageWidth() * 10 + 2;

        // Calcula la altura necesaria para la actividad
        $pdf->SetFont('Arial', '', 12);
        $requiredHeight += $pdf->GetStringWidth($actividadText) / $pdf->GetPageWidth() * 10 + 2;

        if ($start_y + $requiredHeight > $pdf->GetPageHeight() - $bottom_margin) {
            $pdf->AddPage();
        }

        // Ahora agrega el bloque y actividad al PDF
        if ($row['bloque'] != $current_block) {
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->MultiCell(0, 10, $bloqueText, 0, 'L');
            $current_block = $row['bloque'];
        }
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(0, 10, $actividadText, 0, 'J');
    }

    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="informacion_bloques_proyecto_' . $id_proyecto . '.pdf"');
    $pdf->Output('D');
} else {
    echo "No se encontraron actividades para el proyecto.";
}
?>
