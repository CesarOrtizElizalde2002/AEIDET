
<?php
// Incluir la conexión a la base de datos
require_once '../MODELO/conexion.php';
 include_once("../VISTA/encabezados/encabezado_y_pie_admin.php");

// Asegúrate de que hay un ID en la URL
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Preparar la sentencia
    $stmt = $conexion->prepare("SELECT id, nombre, apellido_paterno, apellido_materno, usuario FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);

    // Ejecutar la consulta
    $stmt->execute();

    // Obtener los resultados
    $result = $stmt->get_result();
    if ($usuario = $result->fetch_assoc()) {
        // Mostrar el formulario con los datos del usuario para editar
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Editar Usuario</title>
            <!-- Asegúrate de incluir tus estilos CSS aquí si los necesitas -->
            <link rel="stylesheet" href="../ESTILO/estilo_reg_proyectoss.css"> 
            

            
        </head>
        <br>
        <br>
        <br>
        <body>
        	
            <form action="../MODELO/modificar_alumnos.php" method="post">
            	<h2> Usuario Para Actualizar</h2>
                <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
                <label for="nombre">Nombre:</label>
                <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>"><br>
                <label for="apellido_paterno">Apellido Paterno:</label>
                <input type="text" name="apellido_paterno" value="<?php echo $usuario['apellido_paterno']; ?>"><br>
                <label for="apellido_materno">Apellido Materno:</label>
                <input type="text" name="apellido_materno" value="<?php echo $usuario['apellido_materno']; ?>"><br>
                <label for="usuario">Usuario:</label>
                <input type="text" name="usuario" value="<?php echo $usuario['usuario']; ?>"><br>
                <input type="submit" value="Actualizar">
            </form>
        </body>
        <br>
        
    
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
