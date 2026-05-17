<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_profesor.php');

$id_proyecto = $_GET['id_proyecto'] ?? '';
?>
<!DOCTYPE html>

<html lang="es">


<head>
    <meta charset="UTF-8">
    <title>Registro De Usuarios</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_registrar_usuarios.css">
</head>
<br><br><br>
<body>
    <form action="../MODELO/registrar_alumnos.php?id_proyecto=<?php echo $id_proyecto; ?>" method="POST">
        <h2>REGISTRAR "ALUMNOS"</h2>
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="apellido_paterno" placeholder="Apellido Paterno" required>
        <input type="text" name="apellido_materno" placeholder="Apellido Materno" required>
        <input type="text" name="usuario" placeholder="Correo" required>
        <input type="password" name="contrasena" placeholder="Contraseña" required>

        <select name="id_rol" required>
            <option value="3" selected>ALUMNO</option>
        </select>
        </br>
        <input type="submit" value="Registrar">
    </form>
</body><br>
</html>
