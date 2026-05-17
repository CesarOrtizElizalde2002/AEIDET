<?php
require_once($_SERVER['DOCUMENT_ROOT'].'/cet/tcpdf/tcpdf.php'); 
require_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');
session_start();

class MIPDF extends TCPDF {
    public function Header() {
        $this->Image($_SERVER['DOCUMENT_ROOT'].'/cet/IMAGENES/1.jpg', 15, 10, 30); // Logo SEP
        $this->Image($_SERVER['DOCUMENT_ROOT'].'/cet/IMAGENES/3.jpg', 160, 10, 30); // Logo CET
        $this->Ln(25);
    }
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica','I',8);
        $this->Cell(0,10,'Página '.$this->getAliasNumPage().' de '.$this->getAliasNbPages(),0,0,'C');
    }
}

$id_usuario = $_SESSION['id_usuario'];

// 🔹 Consulta proyectos del docente con calificación
$sql = "
    SELECT p.id_proyecto, p.nombre_proyecto, cp.calificacion
    FROM proyectos p
    INNER JOIN participante_proyectos pp ON p.id_proyecto = pp.id_proyecto
    LEFT JOIN calificacion_proyecto cp ON p.id_proyecto = cp.id_proyecto
    WHERE pp.id_usuario = ?
";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();

// 🔹 Crear PDF
$pdf = new MIPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistema CET');
$pdf->SetTitle('Reporte de Proyectos del Docente');
$pdf->SetMargins(15, 40, 15);
$pdf->AddPage();

// 🔹 Título
$pdf->SetFont('helvetica','B',14);
$pdf->Cell(0,10,'Reporte de Proyectos del Docente',0,1,'C');
$pdf->Ln(10);

// 🔹 Encabezado tabla
$pdf->SetFont('helvetica','',9);
$html = '
<table border="1" cellpadding="4">
    <thead>
        <tr style="background-color:#f0f0f0;">
            <th><b>Proyecto / Datos</b></th>
        </tr>
    </thead>
    <tbody>
';

while ($row = $result->fetch_assoc()) {
    // 🔹 Obtener integrantes separados
    $alumnos = "";
    $asesores = "";

    $queryInt = $conexion->query("
        SELECT u.nombre, u.apellido_paterno, u.apellido_materno, pp.tipo_asignacion
        FROM participante_proyectos pp
        INNER JOIN usuarios u ON pp.id_usuario = u.id
        WHERE pp.id_proyecto = ".$row['id_proyecto']
    );

    while ($int = $queryInt->fetch_assoc()) {
        $nombreCompleto = $int['nombre']." ".$int['apellido_paterno']." ".$int['apellido_materno'];
        if ($int['tipo_asignacion'] == 'AUTOR') {
            continue; // docente principal
        } elseif (in_array($int['tipo_asignacion'], ['METODOLOGICO','TECNICO'])) {
            $asesores .= $nombreCompleto." (".$int['tipo_asignacion'].") | ";
        } else {
            $alumnos .= $nombreCompleto." | ";
        }
    }

    // 🔹 Calcular avance como porcentaje de calificaciones registradas
    $avanceQuery = $conexion->query("
        SELECT COUNT(*) AS total FROM calificacion_proyecto WHERE id_proyecto = ".$row['id_proyecto']
    );
    $avanceData = $avanceQuery->fetch_assoc();
    $avance = ($avanceData['total'] > 0) ? round(($avanceData['total'] / 10) * 100).'%' : '0%'; 
    // aquí supongo 10 bloques como máximo, ajusta según tu lógica real

    // 🔹 Fila compacta con todos los datos juntos
    $html .= "
        <tr>
            <td>
                <b>Proyecto:</b> {$row['nombre_proyecto']} |
                <b>Calificación:</b> ".($row['calificacion'] ?? 'N/A')." |
                <b>Alumnos:</b> $alumnos
                <b>Asesores:</b> $asesores
                <b>Avance:</b> $avance
            </td>
        </tr>
    ";
}

$html .= '</tbody></table>';

$pdf->writeHTML($html, true, false, false, false, '');
$pdf->Output('reporte_docente.pdf','I');
