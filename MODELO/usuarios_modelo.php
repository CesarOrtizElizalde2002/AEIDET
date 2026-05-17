<?php
// MODELO/UsuarioModelo.php
function obtenerNombreApellido($conexion, $usuario) {
    $consulta = "SELECT nombre, apellido_paterno FROM usuarios WHERE usuario = ?";
    $stmt = $conexion->prepare($consulta);
    if (!$stmt) {
        error_log("Error al preparar la consulta: " . $conexion->error);
        return false;
    }
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    if ($stmt->error) {
        error_log("Error al ejecutar la consulta: " . $stmt->error);
        return false;
    }
    $stmt->bind_result($nombre, $apellidoPaterno);
    $stmt->fetch();
    $stmt->close();
    
    return array("nombre" => $nombre, "apellido_paterno" => $apellidoPaterno);
}

?>