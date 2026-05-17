<?php
require '../MODELO/conexion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['user_id'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conexion->prepare("UPDATE usuarios SET contrasena = ? WHERE id = ?");
    $stmt->bind_param("si", $password, $id);

    if ($stmt->execute()) {
        // Eliminar token usado
        $conexion->query("DELETE FROM password_resets WHERE user_id = $id");
        echo "Contraseña actualizada. Ahora puedes iniciar sesión.";
    } else {
        echo "Error al actualizar contraseña.";
    }
}
