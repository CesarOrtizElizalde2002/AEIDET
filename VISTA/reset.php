<?php
require '../MODELO/conexion.php';

if (!isset($_GET['token'])) {
    die("Token inválido.");
}

$token = $_GET['token'];
$stmt = $conexion->prepare("SELECT user_id, expira FROM password_resets WHERE token = ?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if (strtotime($row['expira']) < time()) {
        die("El enlace ha expirado.");
    }
    $user_id = $row['user_id'];
} else {
    die("Token no válido.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Restablecer contraseña</title>
</head>
<body>
  <h2>Nueva contraseña</h2>
  <form action="actualizar_password.php" method="POST">
    <input type="hidden" name="user_id" value="<?= $user_id ?>">
    <label for="password">Nueva contraseña:</label>
    <input type="password" name="password" required>
    <button type="submit">Actualizar</button>
  </form>
</body>
</html>
