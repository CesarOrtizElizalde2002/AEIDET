<?php
// Incluir la conexión a la base de datos
require_once '../MODELO/conexion.php';
include_once("../VISTA/encabezado_y_pie_admin.php");

// Asegúrate de que hay un ID en la URL
if(isset($_GET['id_biblioteca'])){
    $id_biblioteca = (int)$_GET['id_biblioteca'];

    // Preparar la sentencia
    $stmt = $conexion->prepare("SELECT id_biblioteca, titulo, link_biblioteca, descripcion FROM biblioteca_ayuda WHERE id_biblioteca = ?");
    $stmt->bind_param("i", $id_biblioteca);

    // Ejecutar la consulta
    $stmt->execute();

    // Obtener los resultados
    $result = $stmt->get_result();
    if ($libro = $result->fetch_assoc()) {
        // Mostrar el formulario con los datos del libro para editar
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Modificar Libro </title>
            <link rel="stylesheet" href="../ESTILO/estilo_reg_proyectoss.css"> 
        </head>
        <body><br><br><br>
            
            <form action="../CONTROLADOR/controlador_modificar_libro.php" method="post">
                <h1>📚 Modificar Libro </h1>
                <input type="hidden" name="id_biblioteca" value="<?php echo htmlspecialchars($libro['id_biblioteca']); ?>">
                <label for="titulo">Título:</label>
                <input type="text" name="titulo" value="<?php echo htmlspecialchars($libro['titulo']); ?>" required><br>
                <label for="link_biblioteca">Link del libro:</label>
                <input type="text" name="link_biblioteca" value="<?php echo htmlspecialchars($libro['link_biblioteca']); ?>" required><br>
                <label for="descripcion">Descripción:</label>
                <textarea name="descripcion" rows="4" cols="50"><?php echo htmlspecialchars($libro['descripcion']); ?></textarea><br>
                <input type="submit" value="Actualizar">
            </form>
        </body><br>
        </html>
        <?php
    } else {
        echo "Libro no encontrado.";
    }
    $stmt->close();
    $conexion->close();
} else {
    echo "ID no proporcionado.";
}
?>
