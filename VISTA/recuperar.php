<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Recuperar Contraseña</title>
</head>
<body>
  <h2>Recuperar Contraseña</h2>
  <form action="enviar_correo.php" method="POST">
    <label for="correo">Ingresa tu correo:</label>
    <input type="email" name="correo" required>
    <button type="submit">Enviar enlace</button>
  </form>
</body>
</html>