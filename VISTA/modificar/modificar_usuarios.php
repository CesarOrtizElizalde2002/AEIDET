<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Evitar caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");


// Verificar sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}

// Incluir encabezados según rol
if ($_SESSION['rol'] == 4) {
    // SUPERADMIN
    include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_global.php');
} else if ($_SESSION['rol'] == 5) {
    // VINCULADOR ESTATAL
    include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_vin_estatal.php');
} else if ($_SESSION['rol'] ==6) {
    // ROL ESPECIAL 6
    include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_pres_AEIDET.php');
} else if ($_SESSION['rol'] ==7) {
    // ROL ESPECIAL 7
    include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_vin_plt.php');
} else if ($_SESSION['rol'] ==8) {
    // ROL ESPECIAL 8
    include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_pres_ALIDET.php');
} else if (isset($_SESSION['id_institucion'])) {
    // ADMIN LOCAL (cualquier otro rol con institución)
    include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_local.php');
}

// Si el formulario ya fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $apellido_paterno = $_POST['apellido_paterno'];
    $apellido_materno = $_POST['apellido_materno'];
    $usuario = $_POST['usuario'];
	$email = $_POST['correo'];
    $password = $_POST['contrasena']; // puede venir vacío

    if (!empty($password)) {
        // Si el usuario escribió nueva contraseña → encriptar
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conexion->prepare("UPDATE usuarios 
                                    SET nombre=?, apellido_paterno=?, apellido_materno=?, usuario=?, correo=?, contrasena=? 
                                    WHERE id=?");
        $stmt->bind_param("ssssssi", $nombre, $apellido_paterno, $apellido_materno, $usuario, $email, $passwordHash, $id);
    } else {
        // Si no escribió nueva contraseña → no la cambiamos
        $stmt = $conexion->prepare("UPDATE usuarios 
                                    SET nombre=?, apellido_paterno=?, apellido_materno=?, usuario=?, correo=? 
                                    WHERE id=?");
        $stmt->bind_param("sssssi", $nombre, $apellido_paterno, $apellido_materno, $usuario, $email, $id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Usuario actualizado correctamente'); window.history.back();</script>";
		} else {
        echo "Error al actualizar: " . $stmt->error;
    }

    $stmt->close();
    $conexion->close();
    exit;
}

// Si NO se envió formulario → mostrar el usuario para editar
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conexion->prepare("SELECT id, nombre, apellido_paterno, apellido_materno, usuario, correo FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($usuario = $result->fetch_assoc()) {
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Editar Usuario</title>
            <link rel="stylesheet" href="../../ESTILO/estilo_reg_proyectoss.css">
        </head>
        <body>
        <br><br><br>
        <form action="" method="post">
            <h2>Usuario Para Actualizar</h2>
            <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>"><br>

            <label for="apellido_paterno">Apellido Paterno:</label>
            <input type="text" name="apellido_paterno" value="<?php echo $usuario['apellido_paterno']; ?>"><br>

            <label for="apellido_materno">Apellido Materno:</label>
            <input type="text" name="apellido_materno" value="<?php echo $usuario['apellido_materno']; ?>"><br>

            <label for="usuario">Usuario:</label>
            <input type="text" name="usuario" value="<?php echo $usuario['usuario']; ?>"><br>
			
			<label for="correo">Correo:</label>
            <input type="text" name="correo" value="<?php echo $usuario['correo']; ?>"><br>

            <label for="contrasena">Nueva Contraseña (opcional):</label>
            <input type="password" name="contrasena" placeholder="Dejar en blanco para no cambiar"><br>

            <input type="submit" value="Actualizar">
        </form>
        </body>
        </html>
        <?php
    } else {
        echo "Usuario no encontrado.";
    }
    $stmt->close();
    $conexion->close();
} else {
    echo "ID no proporcionado.";
}
?>