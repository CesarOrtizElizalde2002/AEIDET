<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

function obtenerUsuariosConRol1($q = "", $rol = "") {
    global $conexion;
	
	/*Realizamos consulta a BD para mostrar los campos del usuario, sus roles haciendo un Join a la tabla de cargos y 
	el acronimo de su institucin para que muestre */
    $sql = "SELECT 
                u.id, 
                u.nombre, 
                u.apellido_paterno, 
                u.apellido_materno, 
                u.usuario, 
                u.correo, 
                u.contrasena, 
                u.fecha_creacion,
                c.descripcion AS rol,
                d.acronimo AS institucion
            FROM usuarios u
            INNER JOIN cargo c ON u.id_rol = c.id
            INNER JOIN instituciones d ON u.id_institucion = d.cct
            WHERE 1=1"; 
    if (!empty($q)) {
        $q = mysqli_real_escape_string($conexion, $q);
        $sql .= " AND (
            u.nombre LIKE '%$q%' OR 
            u.apellido_paterno LIKE '%$q%' OR 
            u.apellido_materno LIKE '%$q%' OR
			d.acronimo LIKE '%$q%' OR
            u.correo LIKE '%$q%'
        )";
    }

    if (!empty($rol)) {
        $rol = mysqli_real_escape_string($conexion, $rol);
        $sql .= " AND c.descripcion = '$rol'";
    }

    $resultado = mysqli_query($conexion, $sql);

    $usuarios = [];
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        while($fila = mysqli_fetch_assoc($resultado)) {
            $usuarios[] = $fila;
        }
    }

    return $usuarios;
}
?>