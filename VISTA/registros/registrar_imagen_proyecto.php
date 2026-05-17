<?php
// Asegúrate de tener una sesión iniciada para manejar IDs de proyecto y mensajes
session_start();

if (!isset($_GET['id_proyecto'])) {
    echo "ID de proyecto no especificado.";
    exit;
}

$id_proyecto = $_GET['id_proyecto'];
$success = isset($_GET['success']) ? $_GET['success'] : null;
?>

<!DOCTYPE html>
<html lang="es">
<?php include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_local.php'); ?>
<head>
    <meta charset="UTF-8">
    <title>Cargar Imagen de Proyectos</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_guardar_imagen_proyectos.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <br><br><br>
    <h2>CARGAR IMAGEN AL PROYECTO DE EMPRENDIMIENTO</h2>
    <form id="imageForm" action="../../MODELO/registrar_imagen_proyecto.php" method="post" enctype="multipart/form-data">
        <!-- Campo oculto para mantener el ID del proyecto -->
        <input type="hidden" name="id_proyecto" value="<?php echo $id_proyecto; ?>">

        <label for="imagen">Imagen:</label>
        <input type="file" name="imagen" required><br>

        <input type="submit" id="uploadButton" name="guardar_imagen" value="Cargar Imagen">
    </form>
    <br><br>
</body>
<script>
document.getElementById('uploadButton').addEventListener('click', function(event) {
    event.preventDefault();
    Swal.fire({
        title: '¿Deseas cargar esta imagen?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, cargar',
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('imageForm').submit();
        }
    });
});

<?php if ($success): ?>
Swal.fire({
    title: '¡Éxito!',
    text: 'La imagen fue cargada con éxito.',
    icon: 'success',
    confirmButtonColor: '#3085d6',
    confirmButtonText: 'OK'
});
<?php endif; ?>
</script>
</html>