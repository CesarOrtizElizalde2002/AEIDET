<?php
require_once('../tcpdf/tcpdf.php');
require_once('../MODELO/conexion.php');
session_start();

class MIPDF extends TCPDF {
    public function Header() {
        $this->Image('../IMAGENES/1.jpg', 15, 10, 30); // Logo SEP
        $this->Image('../IMAGENES/3.jpg', 160, 10, 30); // Logo CET
        $this->Ln(25);
    }
    public function Footer() {}
}

// 🔹 Consulta todas las instituciones
$sql = "SELECT cct, nombre_Insti, acronimo, direccion, telefono, estado 
        FROM instituciones 
        ORDER BY acronimo";

$result = $conexion->query($sql);

// 🔹 Crear PDF
$pdf = new MIPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistema CET');
$pdf->SetTitle('Reporte Global de Instituciones');
$pdf->SetMargins(15, 40, 15);
$pdf->setPrintHeader(true);
$pdf->setPrintFooter(false);
$pdf->AddPage();

// 🔹 Título
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Reporte Global de Instituciones', 0, 1, 'C');
$pdf->Ln(10);

// 🔹 Encabezado de tabla
$pdf->SetFont('helvetica', '', 9);
$html = '
<table border="1" cellpadding="4">
    <thead>
        <tr style="background-color:#f0f0f0;">
            <th><b>CCT</b></th>
            <th><b>Nombre</b></th>
            <th><b>Acrónimo</b></th>
            <th><b>Dirección</b></th>
            <th><b>Teléfono</b></th>
            <th><b>Estado</b></th>
        </tr>
    </thead>
    <tbody>
';

while ($row = $result->fetch_assoc()) {
    $html .= "
        <tr>
            <td>{$row['cct']}</td>
            <td>{$row['nombre_Insti']}</td>
            <td>{$row['acronimo']}</td>
            <td>{$row['direccion']}</td>
            <td>{$row['telefono']}</td>
            <td>{$row['estado']}</td>
        </tr>
    ";
}

$html .= '</tbody></table>';

$pdf->writeHTML($html, true, false, false, false, '');
$pdf->Output('instituciones_global.pdf', 'I');
