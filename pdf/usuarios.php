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

// 🔹 Filtrar por institución del usuario en sesión
$idInstitucion = $_SESSION['id_institucion'] ?? null;

$sql = "SELECT u.id, u.nombre, u.apellido_paterno, u.apellido_materno, 
               u.usuario, u.correo, c.descripcion AS rol, i.nombre_Insti
        FROM usuarios u
        INNER JOIN instituciones i ON u.id_institucion = i.cct
        INNER JOIN cargo c ON u.id_rol = c.id
        WHERE u.id_institucion = ?
        ORDER BY u.id_rol, u.nombre";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $idInstitucion);
$stmt->execute();
$result = $stmt->get_result();

$pdf = new MIPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistema CET');
$pdf->SetTitle('Reporte Local de Usuarios');
$pdf->SetMargins(15, 40, 15);
$pdf->setPrintHeader(true);
$pdf->setPrintFooter(false);
$pdf->AddPage();

$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Reporte Local de Usuarios', 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('helvetica', '', 9);
$html = '
<table border="1" cellpadding="4">
    <thead>
        <tr style="background-color:#f0f0f0;">
            <th><b>ID</b></th>
            <th><b>Nombre</b></th>
            <th><b>Apellido Paterno</b></th>
            <th><b>Apellido Materno</b></th>
            <th><b>Usuario</b></th>
            <th><b>Correo</b></th>
            <th><b>Rol</b></th>
        </tr>
    </thead>
    <tbody>
';

while ($row = $result->fetch_assoc()) {
    $html .= "
        <tr>
            <td>{$row['id']}</td>
            <td>{$row['nombre']}</td>
            <td>{$row['apellido_paterno']}</td>
            <td>{$row['apellido_materno']}</td>
            <td>{$row['usuario']}</td>
            <td>{$row['correo']}</td>
            <td>{$row['rol']}</td>
        </tr>
    ";
}

$html .= '</tbody></table>';

$pdf->writeHTML($html, true, false, false, false, '');
$pdf->Output('usuarios_local.pdf', 'I');