<?php
require('../MODELO/conexion.php');

class ActividadesProyectoModel {
    private $conexion;

    public function __construct() {
        global $conexion;
        $this->conexion = $conexion;
    }

    public function obtenerActividadesPorProyecto($id_proyecto) {
        $sql = "
            SELECT b.nombre_bloque, act.actividad
            FROM (
                SELECT id_bloque, MAX(fecha_actividad) AS fecha_max
                FROM actividades_proyectos
                WHERE id_proyecto = ?
                GROUP BY id_bloque
            ) AS ultimas
            INNER JOIN actividades_proyectos AS act 
                ON act.id_bloque = ultimas.id_bloque 
                AND act.fecha_actividad = ultimas.fecha_max
            INNER JOIN bloques b ON act.id_bloque = b.id_bloque
            WHERE act.id_proyecto = ?
            ORDER BY act.id_bloque
        ";

        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            die("Error al preparar la consulta: " . $this->conexion->error);
        }

        $stmt->bind_param("ii", $id_proyecto, $id_proyecto);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $stmt->close();
        return $resultado;
    }
}
?>
