<?php
require_once '../TCPDF/tcpdf.php';

class BitacoraPDF extends TCPDF {
    private $conexion;

    public function __construct($conexion) {
        parent::__construct('P', 'mm', 'A4', true, 'UTF-8', false);
        $this->conexion = $conexion;

        // Configuración inicial
        $this->SetCreator(PDF_CREATOR);
        $this->SetAuthor('Sistema');
        $this->SetTitle('Bitácora del Proyecto');
        $this->SetMargins(25, 25, 25); // Márgenes 2.5cm
        $this->SetAutoPageBreak(true, 25);
        $this->SetFont('helvetica', '', 12);
        $this->setPrintHeader(false);
        $this->setPrintFooter(false);
    }

    public function generarPDF($idProyecto) {
        $bitacoras = $this->obtenerBitacorasPorProyecto($idProyecto);
        $datosProyecto = $this->obtenerDatosProyecto($idProyecto);

        if (empty($bitacoras)) {
            die("No hay bitácoras para este proyecto.");
        }

        foreach ($bitacoras as $bitacora) {
            $this->AddPage();
            $this->SetFont('dejavusans', '', 12); // Fuente UTF-8
            $this->SetCellHeightRatio(1.5);

            // Fecha de la bitácora
            $fecha = explode(' ', $bitacora['fecha_bitacora'])[0];
            $this->SetY(15);
            $this->SetX(-70);
            $this->Cell(60, 0, "Ciudad de México A: $fecha", 0, 1, 'R');
            $this->Ln(5);

            // Contenido de la bitácora
            $this->writeHTMLCell(0, 0, '', '', $bitacora['informacion'], 0, 1, false, true, 'L', true);
            $this->Ln(5);

            // Imagen si existe
            if (!empty($bitacora['imagen_bitacora'])) {
                $imgData = $bitacora['imagen_bitacora'];
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->buffer($imgData);
                $fileExtension = $this->mimeToExtension($mimeType);

                if ($fileExtension) {
                    $file = tempnam(sys_get_temp_dir(), 'img') . '.' . $fileExtension;
                    file_put_contents($file, $imgData);

                    list($width, $height) = getimagesize($file);
                    $maxWidth = 120;
                    $maxHeight = 80;
                    $ratio = min($maxWidth / $width, $maxHeight / $height);
                    $newWidth = $width * $ratio;
                    $newHeight = $height * $ratio;

                    if ($this->GetY() + $newHeight > $this->getPageHeight() - 50) {
                        $this->AddPage();
                    }

                    $imgX = ($this->getPageWidth() - $newWidth) / 2;
                    $this->Image($file, $imgX, $this->GetY(), $newWidth, $newHeight);
                    unlink($file);
                    $this->Ln($newHeight + 5);
                }
            }

            // Horas de la bitácora
            $this->Cell(0, 10, 'Hora de inicio: ' . $bitacora['hora_inicio'] . ' hrs    Hora de término: ' . $bitacora['hora_termino'] . ' hrs', 0, 1, 'C');
            $this->Ln(10);

            // --- Sección de firmas ---
            $this->Ln(10);

            $widthColumn = ($this->getPageWidth() - 50) / 3; // Máximo 3 alumnos por línea

            // Alumnos (horizontal, hasta 3 por línea)
            $alumnos = $datosProyecto['alumnos'];
            $count = 0;
            $xStart = 25;
            $yStart = $this->GetY();
            foreach ($alumnos as $alumno) {
                $x = $xStart + ($count % 3) * $widthColumn;
                $y = $yStart + floor($count / 3) * 25; // Altura por fila
                $this->SetXY($x, $y);
                $this->Line($x, $y, $x + $widthColumn - 10, $y);
                $this->SetXY($x, $y + 2);
                $this->Cell($widthColumn - 10, 10, $alumno, 0, 0, 'C');
                $count++;
            }
            $this->Ln(floor(($count-1)/3 +1)*25 + 10);

            // Asesores
            $asesorTecnico = $datosProyecto['asesor_tecnico'] ?? 'Asesor Técnico';
            $asesorMetodologico = $datosProyecto['asesor_metodologico'] ?? 'Asesor Metodológico';

            $x = 25;
            $y = $this->GetY();
            $this->SetXY($x, $y);
            $this->Line($x, $y, $x + $widthColumn, $y);
            $this->Line($x + $widthColumn + 10, $y, $x + 2*$widthColumn + 10, $y);
            $this->SetXY($x, $y + 2);
            $this->Cell($widthColumn, 10, $asesorTecnico, 0, 0, 'C');
            $this->Cell($widthColumn + 10, 10, $asesorMetodologico, 0, 1, 'C');
            $this->Ln(20);

            // Presidente ALIDET
            $midPoint = $this->getPageWidth() / 2;
            $this->Line($midPoint - $widthColumn/2, $this->GetY(), $midPoint + $widthColumn/2, $this->GetY());
            $this->Ln(2);
            $this->Cell(0, 10, 'Presidente ALIDET', 0, 1, 'C');
        }

        $this->Output('bitacoras_' . $idProyecto . '.pdf', 'D');
    }

    private function obtenerBitacorasPorProyecto($idProyecto) {
        $sql = "SELECT id_bitacora, informacion, fecha_bitacora, hora_inicio, hora_termino, imagen_bitacora
                FROM bitacora
                WHERE id_proyecto = ?
                ORDER BY fecha_bitacora ASC, id_bitacora ASC";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $idProyecto);
        $stmt->execute();
        $result = $stmt->get_result();
        $bitacoras = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $bitacoras;
    }

    private function obtenerDatosProyecto($idProyecto) {
        $datos = [];

        // Obtener alumnos
        $stmt = $this->conexion->prepare("
            SELECT u.nombre
            FROM participante_proyectos pp
            JOIN usuarios u ON pp.id_usuario = u.id
            WHERE pp.id_proyecto = ? AND u.id_rol = 3
        ");
        $stmt->bind_param("i", $idProyecto);
        $stmt->execute();
        $res = $stmt->get_result();
        $alumnos = [];
        while($row = $res->fetch_assoc()) {
            $alumnos[] = $row['nombre'];
        }
        $datos['alumnos'] = $alumnos;
        $stmt->close();

        // Obtener asesores
$stmt = $this->conexion->prepare("
    SELECT u.nombre, pp.tipo_asignacion
    FROM participante_proyectos pp
    JOIN usuarios u ON pp.id_usuario = u.id
    WHERE pp.id_proyecto = ? AND pp.tipo_asignacion IN ('TECNICO','METODOLOGICO')
");
$stmt->bind_param("i", $idProyecto);
$stmt->execute();
$res = $stmt->get_result();
$datos['asesor_tecnico'] = null;
$datos['asesor_metodologico'] = null;
while($row = $res->fetch_assoc()) {
    if(strtolower($row['tipo_asignacion']) === 'tecnico') {
        $datos['asesor_tecnico'] = $row['nombre'];
    }
    if(strtolower($row['tipo_asignacion']) === 'metodologico') {
        $datos['asesor_metodologico'] = $row['nombre'];
    }
}
$stmt->close();

        return $datos;
    }

    private function mimeToExtension($mimeType) {
        $mimeMap = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif'
        ];
        return $mimeMap[$mimeType] ?? false;
    }
}
?>
