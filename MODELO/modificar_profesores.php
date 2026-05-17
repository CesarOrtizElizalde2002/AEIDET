
<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

// Asegúrate de que los datos necesarios están presentes
if(isset($_POST['id']) && isset($_POST['nombre']) && isset($_POST['apellido_paterno']) && isset($_POST['apellido_materno']) && isset($_POST['usuario'])){
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $apellido_paterno = $_POST['apellido_paterno'];
    $apellido_materno = $_POST['apellido_materno'];
    $usuario = $_POST['usuario'];

    // Preparar la consulta para actualizar el usuario
    $stmt = $conexion->prepare("UPDATE usuarios SET nombre = ?, apellido_paterno = ?, apellido_materno = ?, usuario = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $nombre, $apellido_paterno, $apellido_materno, $usuario, $id);

    // Ejecutar la actualización
    if($stmt->execute()){
        echo "<script>alert('Usuario actualizado con éxito.'); window.location.href='../mostrar/mostrar_profesores.php';</script>";
    } else {
        echo "<script>alert('Error al actualizar el usuario.'); window.location.href='../modificar/modificar_usuario.php?id=".$id."';</script>";
    }

    // Cerrar la sentencia y la conexión
    $stmt->close();
    $conexion->close();
} else {
    echo "Datos insuficientes para la actualización.";
}
?>
