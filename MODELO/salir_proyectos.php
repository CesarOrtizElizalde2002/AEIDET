
<?php
// Incluir el archivo de conexión a la base de datos.
include_once '../MODELO/conexion.php';

function salirProyecto($id_participante) {
    global $conexion;

    $query = "DELETE FROM participante_proyectos WHERE id_participante = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $id_participante);

    if ($stmt->execute()) {
        // Si la eliminación fue exitosa, redirigir a la página de proyectos.
        header("Location: ../VISTA/mostrar_proyectos_profesores.php?exito=1");
        exit;
    } else {
        // Si hubo un error, redirigir a la página de proyectos con un mensaje de error.
        header("Location: ../VISTA/mostrar_proyectos_profesores.php?error=1");
        exit;
    }
}

// Verificar si se recibió el id_participante a través de GET.
if (isset($_GET['id_participante'])) {
    $id_participante = $_GET['id_participante'];
    salirProyecto($id_participante);
}
?>


