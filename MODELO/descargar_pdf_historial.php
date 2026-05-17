<?php
// ActividadesProyectoModel.php
require('../MODELO/conexion.php');

class ActividadesProyectoModel {
    private $conexion;

    public function __construct() {
        global $conexion;
        $this->conexion = $conexion;
    }

    public function obtenerActividadesPorProyecto($id_proyecto) {
        $sql = "
            SELECT b.nombre_bloque AS bloque, a.actividad
            FROM (
                SELECT id_bloque, MAX(fecha_actividad) AS fecha_max
                FROM historial_actividades_proyectos
                WHERE id_proyecto = ?
                GROUP BY id_bloque
            ) AS ultimas
            INNER JOIN historial_actividades_proyectos AS a 
                ON a.id_bloque = ultimas.id_bloque AND a.fecha_actividad = ultimas.fecha_max
            INNER JOIN proyectos AS p 
                ON a.id_proyecto = p.id_proyecto
            LEFT JOIN bloques AS b 
                ON a.id_bloque = b.id_bloque
            WHERE p.id_proyecto = ?
            ORDER BY b.orden, a.id_bloque
        ";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("ii", $id_proyecto, $id_proyecto);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>