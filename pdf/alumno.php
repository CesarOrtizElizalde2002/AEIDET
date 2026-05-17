<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');
require_once($_SERVER['DOCUMENT_ROOT'].'/cet/tcpdf/tcpdf.php');

$id_usuario = $_SESSION['id_usuario'] ?? null;
if (!$id_usuario) {
    header("Location: ../index.php");
    exit;
}

// Consulta proyecto del alumno
$queryProyecto = "SELECT p.id_proyecto, p.nombre_proyecto, p.fecha_proyecto, p.fecha_termino,
                         i.nombre_Insti, i.acronimo, p.tipo_proyecto, p.categoria
                  FROM proyectos p
                  INNER JOIN instituciones i ON p.id_institucion = i.cct
                  WHERE p.id_proyecto = (SELECT id_proyecto FROM participante_proyectos WHERE id_usuario = ? LIMIT 1)";
$stmt = $conexion->prepare($queryProyecto);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();
$proyectoData = $result->fetch_assoc();
$stmt->close();

// Si no hay proyecto, alerta y salir
if (!$proyectoData) {
    echo "<script>alert('Aún no cuentas con algún proyecto asignado');window.history.back();</script>";
    exit;
}

// Ahora sí puedes usar $proyectoData sin warnings
$id_proyecto     = $proyectoData['id_proyecto'];
$nombreProyecto  = $proyectoData['nombre_proyecto'];
$fechaCreacion   = $proyectoData['fecha_proyecto'];
$fechaTermino    = $proyectoData['fecha_termino'];
$nombreInstituto = $proyectoData['nombre_Insti'];
$acronimo        = $proyectoData['acronimo'];
$tipoProyecto    = $proyectoData['tipo_proyecto'];
$categoria       = $proyectoData['categoria'];
$estadoProyecto  = empty($fechaTermino) ? 'En curso' : 'Finalizado';

// ======================
// Integrantes
// ======================
$queryIntegrantes = "SELECT CONCAT(u.nombre,' ',u.apellido_paterno,' ',u.apellido_materno) AS nombre
                     FROM usuarios u
                     INNER JOIN participante_proyectos pp ON u.id = pp.id_usuario
                     WHERE pp.id_proyecto = ? AND (pp.tipo_asignacion = '' OR pp.tipo_asignacion = 'AUTOR')";
$stmt = $conexion->prepare($queryIntegrantes);
$stmt->bind_param("i", $id_proyecto);
$stmt->execute();
$resIntegrantes = $stmt->get_result();
$integrantes = [];
while ($row = $resIntegrantes->fetch_assoc()) {
    $integrantes[] = $row['nombre'];
}
$stmt->close();

// ======================
// Asesores
// ======================
$queryAsesores = "SELECT CONCAT(u.nombre,' ',u.apellido_paterno,' ',u.apellido_materno) AS nombre, pp.tipo_asignacion
                  FROM usuarios u
                  INNER JOIN participante_proyectos pp ON u.id = pp.id_usuario
                  WHERE pp.id_proyecto = ? AND pp.tipo_asignacion IN ('METODOLOGICO','TECNICO')";
$stmt = $conexion->prepare($queryAsesores);
$stmt->bind_param("i", $id_proyecto);
$stmt->execute();
$resAsesores = $stmt->get_result();
$asesores = [];
while ($row = $resAsesores->fetch_assoc()) {
    $asesores[] = $row;
}
$stmt->close();

// ======================
// Bloques y calificaciones
// ======================
$queryBloques = "SELECT b.nombre_bloque, c.calificacion
                 FROM bloques b
                 INNER JOIN calificacion_proyecto c ON b.id_bloque = c.id_bloque
                 WHERE c.id_proyecto = ?
                 ORDER BY b.orden";
$stmt = $conexion->prepare($queryBloques);
$stmt->bind_param("i", $id_proyecto);
$stmt->execute();
$resBloques = $stmt->get_result();
$stmt->close();

$conexion->close();

// ======================
// Clase PDF personalizada
// ======================
class MIPDF extends TCPDF {
    public $instituto;

    public function Header() {
        // Encabezado con logos
        $this->Image('../imagenes/1.jpg', 15, 4, 40, 0, 'JPG');
        $this->Image('../imagenes/2.jpg', 90, 4, 40, 0, 'JPG');
        $this->Image('../imagenes/3.jpg', 160, 4, 45, 0, 'JPG');
        $this->SetFont('dejavusans','B',14);
        $this->SetTextColor(0,0,0);
        $this->Ln(25);
        $this->Cell(0,10,$this->instituto,0,1,'C');
        $this->Line(15, 50, 195, 50);
        $this->Ln(15);
    }

    public function Footer() {
        // Pie con logos
        $this->SetY(-35);
        $this->Image('../imagenes/sep.jpg', 15, 265, 25, 0, 'JPG');
        $this->Image('../imagenes/dgti.jpg', 90, 265, 25, 0, 'JPG');
        $this->Image('../imagenes/gobmx.jpg', 170, 265, 25, 0, 'JPG');
        $this->SetFont('dejavusans','I',8);
        $this->SetTextColor(0,0,0);
        $this->Cell(0,10,'Reporte institucional del '.$this->instituto,0,0,'C');
    }
}

// ======================
// Generar PDF
// ======================
$pdf = new MIPDF();
$pdf->instituto = $nombreInstituto;
$pdf->SetMargins(20, 65, 20);
$pdf->SetAutoPageBreak(true, 45);
$pdf->AddPage();

// Datos principales
$pdf->SetFont('dejavusans','B',12);
$pdf->Cell(0,8,"Proyecto: ".$nombreProyecto,0,1,'L');
$pdf->SetFont('dejavusans','',10);
$pdf->MultiCell(0,6,"Instituto: ".$nombreInstituto." (".$acronimo.")".
                "\nFecha creación: ".$fechaCreacion.
                "\nFecha término: ".($fechaTermino ?? 'En curso').
                "\nTipo: ".$tipoProyecto." | Categoría: ".$categoria,0,'L');
$pdf->Ln(8);

// Integrantes
$pdf->SetFont('dejavusans','B',11);
$pdf->Cell(0,6,"Alumnos",0,1,'L');
$pdf->SetFont('dejavusans','',10);
$htmlAlumnos = '<ul>';
foreach($integrantes as $nombre) {
    $htmlAlumnos .= '<li>'.$nombre.'</li>';
}
$htmlAlumnos .= '</ul>';
$pdf->writeHTML($htmlAlumnos,true,false,true,false,'');
$pdf->Ln(5);

// Asesores
$pdf->SetFont('dejavusans','B',11);
$pdf->Cell(0,6,"Asesores",0,1,'L');
$pdf->SetFont('dejavusans','',10);
$htmlAsesores = '<ul>';
foreach($asesores as $asesor) {
    $htmlAsesores .= '<li>'.$asesor['nombre'].' ('.$asesor['tipo_asignacion'].')</li>';
}
$htmlAsesores .= '</ul>';
$pdf->writeHTML($htmlAsesores,true,false,true,false,'');
$pdf->Ln(8);

// Calificaciones
$htmlCalif = '<table border="1" cellpadding="4"><tr><th>Bloque</th><th>Calificación</th></tr>';
$promedio = 0; $count = 0;
while ($cal = $resBloques->fetch_assoc()) {
    $htmlCalif .= '<tr><td>'.$cal['nombre_bloque'].'</td><td>'.$cal['calificacion'].'</td></tr>';
    $promedio += $cal['calificacion']; $count++;
}
$htmlCalif .= '</table>';
$pdf->writeHTML($htmlCalif,true,false,true,false,'');
$pdf->Ln(5);

if ($count > 0) {
    $pdf->Cell(0,6,"Promedio general: ".round($promedio/$count,1),0,1,'L');
}

// Resumen narrativo
$pdf->SetFont('dejavusans','B',11);
$pdf->Cell(0,6,"Resumen del proyecto",0,1,'L');
$pdf->SetFont('dejavusans','',10);

$textoNarrativa = "
Tu proyecto <b>".$nombreProyecto."</b> del <b>".$nombreInstituto."</b> 
inició el <b>".$fechaCreacion."</b> ".($fechaTermino ? "y concluyó el <b>".$fechaTermino."</b>" : "y actualmente sigue en curso").". 
Se encuentra clasificado como <b>".$tipoProyecto."</b> en la categoría <b>".$categoria."</b>. 
Participan alumnos y asesores (metodológicos y técnicos). 
El promedio general de calificación es de <b>".($count>0 ? round($promedio/$count,1) : 'N/A')."</b>.";
$pdf->writeHTMLCell(0,0,'','',$textoNarrativa,0,1,false,true,'J');

$pdf->Output('reporte_personalizado_alumno.pdf','I');
?>