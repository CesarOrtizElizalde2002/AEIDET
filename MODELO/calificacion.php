<?php
require_once("../MODELO/conexion.php");

class CalificacionModel
{
    private $conexion;

    // Constructor
    public function __construct()
    {
        global $conexion;
        $this->conexion = $conexion;
    }

    // Método para insertar la calificación en la base de datos
    public function insertarCalificacion($id_proyecto, $id_bloque, $comentario, $calificacion)
{
    // Verificar si ya existe un registro con el mismo id_proyecto e id_bloque
    $sql_verificar = "SELECT * FROM calificacion_proyecto WHERE id_proyecto = '$id_proyecto' AND id_bloque = '$id_bloque'";
    $resultado_verificar = mysqli_query($this->conexion, $sql_verificar);

    if (mysqli_num_rows($resultado_verificar) > 0) {
        // Si ya existe, actualizar el registro
        $sql_actualizar = "UPDATE calificacion_proyecto 
                           SET comentarios = '$comentario', calificacion = '$calificacion', fecha_calificacion = NOW() 
                           WHERE id_proyecto = '$id_proyecto' AND id_bloque = '$id_bloque'";

        return mysqli_query($this->conexion, $sql_actualizar);
    } else {
        // Si no existe, insertar un nuevo registro
        $sql_insertar = "INSERT INTO calificacion_proyecto (id_proyecto, id_bloque, comentarios, calificacion, fecha_calificacion) 
                         VALUES ('$id_proyecto', '$id_bloque', '$comentario', '$calificacion', NOW())";

        return mysqli_query($this->conexion, $sql_insertar);
    }
}

}
?>
