<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/cet/tcpdf/tcpdf.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');
session_start();

class MIPDF extends TCPDF {
    public function Header() {
        // Logos institucionales
        $this->Image($_SERVER['DOCUMENT_ROOT'].'/cet/IMAGENES/1.jpg', 15, 10, 30); // Logo SEP
        $this->Image($_SERVER['DOCUMENT_ROOT'].'/cet/IMAGENES/3.jpg', 160, 10, 30); // Logo CET
        $this->Ln(25);
    }
    public function Footer() {}
}

// 🔹 Construir filtros dinámicos
$where = [];
if (!empty($_POST['fase']) && $_POST['fase'] != 'todas') {
    $where[] = "p.fase = '".$conexion->real_escape_string($_POST['fase'])."'";
}
if (!empty($_POST['institucion']) && $_POST['institucion'] != 'todas') {
    $where[] = "p.id_institucion = '".$conexion->real_escape_string($_POST['institucion'])."'";
}
if (!empty($_POST['modalidad']) && $_POST['modalidad'] != 'todas') {
    $where[] = "p.modalidad = '".$conexion->real_escape_string($_POST['modalidad'])."'";
}
if (!empty($_POST['tipo_proyecto']) && $_POST['tipo_proyecto'] != 'todas') {
    $where[] = "p.tipo_proyecto = '".$conexion->real_escape_string($_POST['tipo_proyecto'])."'";
}
if (!empty($_POST['linea_investigacion']) && $_POST['linea_investigacion'] != 'todas') {
    $where[] = "p.linea_investigacion = '".$conexion->real_escape_string($_POST['linea_investigacion'])."'";
}

// 🔹 Consulta con JOIN para traer nombre de institución
$sql = "SELECT p.nombre_proyecto, i.nombre_Insti AS institucion, 
               p.modalidad, p.tipo_proyecto, p.linea_investigacion, p.fase
        FROM proyectos p
        INNER JOIN instituciones i ON p.id_institucion = i.cct";

if (count($where) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY p.nombre_proyecto ASC";

$res = $conexion->query($sql);

// 🔹 Crear PDF
$pdf = new MIPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistema CET');
$pdf->SetTitle('Reporte Personalizado de Proyectos');
$pdf->SetMargins(15, 40, 15);
$pdf->setPrintHeader(true);
$pdf->setPrintFooter(false);
$pdf->AddPage();

// 🔹 Título
$pdf->SetFont('helvetica','B',14);
$pdf->Cell(0,10,'Reporte Personalizado de Proyectos',0,1,'C');
$pdf->Ln(10);

// 🔹 Tabla
$pdf->SetFont('helvetica','',9);
$html = '
<table border="1" cellpadding="4">
    <thead>
        <tr style="background-color:#f0f0f0;">
            <th><b>Proyecto</b></th>
            <th><b>Institución</b></th>
            <th><b>Modalidad</b></th>
            <th><b>Tipo</b></th>
            <th><b>Línea</b></th>
            <th><b>Fase</b></th>
        </tr>
    </thead>
    <tbody>
';

if ($res->num_rows > 0) {
    while($row = $res->fetch_assoc()){
        $html .= "
        <tr>
            <td>{$row['nombre_proyecto']}</td>
            <td>{$row['institucion']}</td>
            <td>{$row['modalidad']}</td>
            <td>{$row['tipo_proyecto']}</td>
            <td>{$row['linea_investigacion']}</td>
            <td>{$row['fase']}</td>
        </tr>";
    }
} else {
    $html .= '<tr><td colspan="6" align="center">No se encontraron proyectos con los filtros seleccionados.</td></tr>';
}

$html .= '</tbody></table>';

$pdf->writeHTML($html, true, false, false, false, '');
$pdf->Output('reporte_personalizado.pdf','I');
