<?php
require_once('../MODELO/conexion.php');

class UsuarioModel {
    // Verifica si el usuario ya existe (por nombre de usuario o correo)
    public function verificarDuplicado($usuario, $correo) {
        global $conexion;

        $sql = "SELECT id FROM usuarios WHERE usuario = ? OR correo = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $usuario, $correo);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        return mysqli_stmt_num_rows($stmt) > 0;
    }

    // Inserta un nuevo usuario con institución incluida
    public function insertarUsuario($nombre, $apellido_paterno, $apellido_materno, $usuario, $correo, $contrasenaEcrypt, $id_rol, $id_institucion) {
        global $conexion;

        $sql_insert = "INSERT INTO usuarios (nombre, apellido_paterno, apellido_materno, usuario, correo, contrasena, fecha_creacion, id_rol, id_institucion) 
                       VALUES (?, ?, ?, ?, ?, ?, NOW(), ?, ?)";
        $stmt_insert = mysqli_prepare($conexion, $sql_insert);
        mysqli_stmt_bind_param($stmt_insert, "ssssssis", $nombre, $apellido_paterno, $apellido_materno, $usuario, $correo, $contrasenaEcrypt, $id_rol, $id_institucion);

        return mysqli_stmt_execute($stmt_insert);
    }
}
?>