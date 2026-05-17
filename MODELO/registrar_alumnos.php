<?php
// Obtén el id_proyecto actual desde la URL o de donde sea que lo tengas
$id_proyecto = $_GET['id_proyecto'] ?? '';

$nombre = $_POST['nombre'];
$apellido_paterno = $_POST['apellido_paterno'];
$apellido_materno = $_POST['apellido_materno'];
$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena']; 
$id_rol = $_POST['id_rol'];

// Encriptar la contraseña
    $contrasenaEnrypt = password_hash($contraseña, PASSWORD_DEFAULT);
	
// Incluir el archivo de conexión
include_once("../MODELO/conexion.php");

// Consulta SQL para insertar el nuevo usuario con NOW() para la fecha_creacion
$sql = "INSERT INTO usuarios (nombre, apellido_paterno, apellido_materno, usuario, contrasena, fecha_creacion, id_rol) VALUES (?, ?, ?, ?, ?, NOW(), ?)";


// Preparar y vincular los parámetros
$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "sssssi", $nombre, $apellido_paterno, $apellido_materno, $usuario, $contrasenaEnrypt, $id_rol);

// Ejecuta la consulta
if (mysqli_stmt_execute($stmt)) {
   // Redirige a la página de asignar_alumno_proyecto con el id_proyecto
   header("Location: ../VISTA/asignar_alumno_proyecto.php?id_proyecto={$id_proyecto}");
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conexion);
}

// Cierra la declaración
mysqli_stmt_close($stmt);

?>


