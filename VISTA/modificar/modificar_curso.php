<?php
// Incluir la conexión a la base de datos
require_once '../MODELO/conexion.php';
include_once("../VISTA/encabezado_y_pie_admin.php");

// Asegúrate de que hay un ID en la URL
if(isset($_GET['id_biblioteca'])){
    $id_biblioteca = (int)$_GET['id_biblioteca'];

    // Preparar la sentencia
    $stmt = $conexion->prepare("SELECT id_biblioteca, titulo, link_biblioteca, descripcion, fecha_de_curso FROM biblioteca_ayuda WHERE id_biblioteca = ?");
    $stmt->bind_param("i", $id_biblioteca);

    // Ejecutar la consulta
    $stmt->execute();

    // Obtener los resultados
    $result = $stmt->get_result();
    if ($curso = $result->fetch_assoc()) {
        // Mostrar el formulario con los datos del curso para editar
        ?>
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Modificar Curso</title>
            <link rel="stylesheet" href="../ESTILO/estilo_reg_proyectoss.css">
        </head>
        <body><br><br><br>
            
            <form action="../CONTROLADOR/controlador_modificar_curso.php" method="post">
                <h1>📘 Modificar Curso</h1>
                <input type="hidden" name="id_biblioteca" value="<?php echo htmlspecialchars($curso['id_biblioteca']); ?>">
                <label for="titulo">Título:</label>
                <input type="text" name="titulo" value="<?php echo htmlspecialchars($curso['titulo']); ?>" required><br>
                <label for="link_biblioteca">Link del curso:</label>
                <input type="text" name="link_biblioteca" value="<?php echo htmlspecialchars($curso['link_biblioteca']); ?>" required><br>
                <label for="descripcion">Descripción:</label>
                <textarea name="descripcion" rows="4" cols="50"><?php echo htmlspecialchars($curso['descripcion']); ?></textarea><br>
                <label for="fecha_de_curso">Fecha del curso:</label>
                <input type="datetime-local" name="fecha_de_curso" value="<?php echo date('Y-m-d\TH:i', strtotime($curso['fecha_de_curso'])); ?>" required><br>
                <input type="submit" value="Actualizar">
            </form>
        </body><br>
        </html>
        <?php
    } else {
        echo "Curso no encontrado.";
    }
    $stmt->close();
    $conexion->close();
} else {
    echo "ID no proporcionado.";
}
?>
