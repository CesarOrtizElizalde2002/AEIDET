<?php
require_once('../tcpdf/tcpdf.php');
require_once('../MODELO/conexion.php');
session_start();

// 🔹 Clase personalizada para encabezado
class MIPDF extends TCPDF {
    public function Header() {
        // Logo SEP a la izquierda
        $this->Image('../IMAGENES/1.jpg', 15, 10, 30);
        // Logo CET a la derecha
        $this->Image('../IMAGENES/3.jpg', 160, 10, 30);
        $this->Ln(25);
    }
    public function Footer() {
        // Sin pie de página
    }
}

function reducirPlantel($nombre) {
    if (stripos($nombre, "Centro de Estudios Tecnológicos Industrial y de Servicios") !== false) {
        preg_match('/N[ºo]\.?\s*(\d+)/i', $nombre, $matches);
        if (!empty($matches[1])) return "CETIS " . $matches[1];
    }
    if (stripos($nombre, "Centro de Bachillerato Tecnológico Industrial y de Servicios") !== false) {
        preg_match('/N[ºo]\.?\s*(\d+)/i', $nombre, $matches);
        if (!empty($matches[1])) return "CBTIS " . $matches[1];
    }
    return $nombre;
}

// 🔹 Filtrar por institución del usuario en sesión
$idInstitucion = $_SESSION['id_institucion'] ?? null;

$sql = "SELECT p.id_proyecto, p.nombre_proyecto, p.modalidad, p.categoria,
               i.nombre_Insti
        FROM proyectos p
        INNER JOIN instituciones i ON p.id_institucion = i.cct
        WHERE p.id_institucion = ?
        ORDER BY p.nombre_proyecto";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $idInstitucion);
$stmt->execute();
$result = $stmt->get_result();

// 🔹 Crear PDF
$pdf = new MIPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Sistema CET');
$pdf->SetTitle('Reporte Local de Proyectos');
$pdf->SetMargins(15, 40, 15);
$pdf->setPrintHeader(true);
$pdf->setPrintFooter(false);
$pdf->AddPage();

// 🔹 Título
$pdf->SetFont('helvetica', 'B', 14);
$pdf->Cell(0, 10, 'Reporte Local de Proyectos', 0, 1, 'C');
$pdf->Ln(10);

// 🔹 Encabezado de tabla
$pdf->SetFont('helvetica', '', 9);
$html = '
<table border="1" cellpadding="4">
    <thead>
        <tr style="background-color:#f0f0f0;">
            <th><b>Nombre del Proyecto</b></th>
            <th><b>Institución</b></th>
            <th><b>Modalidad</b></th>
            <th><b>Categoría</b></th>
            <th><b>Asesores</b></th>
            <th><b>Alumnos</b></th>
            <th><b>Bloques Hechos</b></th>
            <th><b>Bloques Faltantes</b></th>
            <th><b>% Avance</b></th>
        </tr>
    </thead>
    <tbody>
';

while ($row = $result->fetch_assoc()) {
    $plantelReducido = reducirPlantel($row['nombre_Insti']);

    $asesoresQuery = $conexion->query("SELECT COUNT(*) AS total 
                                       FROM participante_proyectos 
                                       WHERE id_proyecto = {$row['id_proyecto']} 
                                       AND tipo_asignacion IN ('METODOLOGICO','TECNICO') 
                                       AND estado='ACTIVO'");
    $cantAsesores = $asesoresQuery->fetch_assoc()['total'] ?? 0;

    $alumnosQuery = $conexion->query("SELECT COUNT(*) AS total 
                                      FROM participante_proyectos 
                                      WHERE id_proyecto = {$row['id_proyecto']} 
                                      AND tipo_asignacion NOT IN ('METODOLOGICO','TECNICO') 
                                      AND estado='ACTIVO'");
    $cantAlumnos = $alumnosQuery->fetch_assoc()['total'] ?? 0;

    $totalBloquesQuery = $conexion->query("SELECT COUNT(*) AS total FROM bloques");
    $totalBloques = $totalBloquesQuery->fetch_assoc()['total'] ?? 0;

    $bloquesHechosQuery = $conexion->query("SELECT COUNT(DISTINCT id_bloque) AS hechos 
                                            FROM calificacion_proyecto 
                                            WHERE id_proyecto = {$row['id_proyecto']} 
                                            AND calificacion > 0");
    $bloquesHechos = $bloquesHechosQuery->fetch_assoc()['hechos'] ?? 0;

    $bloquesFaltantes = $totalBloques - $bloquesHechos;
    $porcentajeAvance = $totalBloques > 0 ? round(($bloquesHechos / $totalBloques) * 100, 2) : 0;

    $html .= "
        <tr>
            <td>{$row['nombre_proyecto']}</td>
            <td>{$plantelReducido}</td>
            <td>{$row['modalidad']}</td>
            <td>{$row['categoria']}</td>
            <td>{$cantAsesores}</td>
            <td>{$cantAlumnos}</td>
            <td>{$bloquesHechos}</td>
            <td>{$bloquesFaltantes}</td>
            <td>{$porcentajeAvance}%</td>
        </tr>
    ";
}

$html .= '
    </tbody>
</table>
';

$pdf->writeHTML($html, true, false, false, false, '');

// 🔹 Salida
$pdf->Output('cali_proyecto_local.pdf', 'I');
