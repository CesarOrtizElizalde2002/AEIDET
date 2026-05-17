<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

function obtenerUsuariosConRol1() {
    global $conexion;

    // Asegurar sesión
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Verificar que exista la institución en la sesión
    if (!isset($_SESSION['id_institucion'])) {
        return []; // no hay institución → regresamos vacío
    }

    $id_institucion = $_SESSION['id_institucion'];

    // CONSULTA CORRECTA
    $sql = "SELECT id, nombre, apellido_paterno, apellido_materno, usuario, correo, contrasena, fecha_creacion
            FROM usuarios
            WHERE id_rol = 3 AND id_institucion = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $id_institucion);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $usuarios = [];
    while ($fila = $resultado->fetch_assoc()) {
        $usuarios[] = $fila;
    }

    return $usuarios;
}
?>
