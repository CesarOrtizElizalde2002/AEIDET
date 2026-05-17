<?php
include_once("../MODELO/calificacion.php");

// Verificar si se recibieron los datos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario
    $comentario = $_POST['comentario'] ?? '';
    $calificacion = floatval ($_POST['calificacion'] ?? ''); 
    $id_proyecto = $_POST['id_proyecto'] ?? '';
    $id_bloque = $_POST['id_bloque'] ?? '';

    // Validar que los campos no estén vacíos
    if (!empty($comentario) && !empty($calificacion) && !empty($id_proyecto) && !empty($id_bloque)) {
        // Crear una instancia del modelo de Calificacion
        $calificacionModel = new CalificacionModel();

        // Llamar al método para insertar la calificación en la base de datos
        $resultado = $calificacionModel->insertarCalificacion($id_proyecto, $id_bloque, $comentario, $calificacion);

        if ($resultado) {
            header("Location: ../VISTA/avance_del_proyecto.php?id_proyecto={$id_proyecto}");
            
        } else {
            echo "Error al registrar la calificación.";
        }
    } else {
        echo "Por favor, complete todos los campos del formulario.";
    }
} else {
    echo "Acceso denegado.";
}
?>
