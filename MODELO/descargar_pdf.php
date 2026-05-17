<?php
require('../TCPDF/tcpdf.php');
require('../MODELO/conexion.php');

class PDF extends TCPDF {
    // Header personalizado con nombre del proyecto
    private $nombre_proyecto;
    public function setNombreProyecto($nombre) {
        $this->nombre_proyecto = $nombre;
    }

    public function Header() {
        if($this->nombre_proyecto) {
            $this->SetFont('helvetica', 'B', 12);
            $this->SetY(10);
            $this->Cell(0, 10, $this->nombre_proyecto, 0, 0, 'C');
        }
        // Número de página arriba a la derecha
        $this->SetFont('helvetica', '', 10);
        $this->SetY(10);
        $this->Cell(0, 10, 'Página '.$this->getAliasNumPage(), 0, 0, 'R');
    }

    public function Footer() {
        // Pie vacío o podrías agregar algo
    }
}

class ActividadesProyectoModel {
    private $conexion;
    public function __construct() {
        global $conexion;
        $this->conexion = $conexion;
    }

    public function obtenerActividadesPorProyecto($id_proyecto) {
        $sql = "
            SELECT b.nombre_bloque, act.actividad
            FROM actividades_proyectos act
            INNER JOIN bloques b ON act.id_bloque = b.id_bloque
            WHERE act.id_proyecto = ?
            ORDER BY act.id_bloque, act.fecha_actividad
        ";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id_proyecto);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $stmt->close();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerNombreProyecto($id_proyecto) {
        $res = $this->conexion->query("SELECT nombre_proyecto FROM proyectos WHERE id_proyecto = $id_proyecto");
        $row = $res->fetch_assoc();
        return $row['nombre_proyecto'] ?? '';
    }
}

// --- Instanciamos modelo y obtenemos datos ---
$id_proyecto = $_GET['id_proyecto'] ?? null;
$model = new ActividadesProyectoModel();
$actividades = $model->obtenerActividadesPorProyecto($id_proyecto);
$nombre_proyecto = $model->obtenerNombreProyecto($id_proyecto);

$pdf = new PDF();
$pdf->setNombreProyecto($nombre_proyecto);

// Márgenes de 2.5 cm
$pdf->SetMargins(25, 25, 25); // izquierda, arriba, derecha
$pdf->SetAutoPageBreak(TRUE, 25); // margen inferior

// Fuente Arial (helvetica), tamaño 12, interlineado 1.5
$pdf->SetFont('helvetica', '', 12);
$pdf->SetCellHeightRatio(1.5);

// Opciones de impresión
$pdf->setPrintHeader(true);
$pdf->setPrintFooter(false);

// Agrupar actividades por bloque
$bloques = [];
foreach ($actividades as $act) {
    $bloques[$act['nombre_bloque']][] = $act['actividad'];
}

// Crear página por bloque
foreach ($bloques as $nombre_bloque => $contenido) {
    $pdf->AddPage();

    // Título del bloque abajo (puedes ponerlo arriba si prefieres)
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->Ln(5); // pequeño margen superior
    $pdf->Cell(0, 6, 'Bloque: '.$nombre_bloque, 0, 1, 'L');
    $pdf->Ln(3);

    $pdf->SetFont('helvetica', '', 12);
    foreach ($contenido as $act_html) {
        // writeHTMLCell respeta el HTML del editor
        $pdf->writeHTMLCell(0, 0, '', '', $act_html, 0, 1, false, true, 'L', true);
        $pdf->Ln(3);
    }
}

$pdf->Output('Reporte_Proyecto.pdf', 'I');
