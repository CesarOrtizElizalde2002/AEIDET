<?php

function borrarUsuarioPorId($conexion, $id) {
    $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        header("Location: ../VISTA/mostrar_administradores.php");
        exit();
    } else {
        echo "No se pudo eliminar el usuario.";
    }

    $stmt->close();
}

include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    borrarUsuarioPorId($conexion, $id);
} else {
    // Manejo de caso en el que no se proporciona un ID
}

?>
