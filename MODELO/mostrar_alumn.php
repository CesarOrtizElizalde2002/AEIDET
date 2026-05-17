<?php
function obtenerProyecto() {
	include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

    $sql = "SELECT proyectos.*, 
                   usuarios.nombre AS nombre_alumno, 
                   usuarios.apellido_paterno AS apellido_paterno_alumno, 
                   usuarios.apellido_materno AS apellido_materno_alumno
            FROM proyectos 
            LEFT JOIN participante_proyectos ON proyectos.id_proyecto = participante_proyectos.id_proyecto
            LEFT JOIN usuarios ON participante_proyectos.id_usuario = usuarios.id AND usuarios.id_rol = 3"; // Asume 2 como el id_rol de asesores

    $resultado = mysqli_query($conexion, $sql);
    $proyectos = [];
    if (mysqli_num_rows($resultado) > 0) {
        while($fila = mysqli_fetch_assoc($resultado)) {
            $proyectos[] = $fila;
        }
    }
    mysqli_close($conexion);
    return $proyectos;
}
?>
