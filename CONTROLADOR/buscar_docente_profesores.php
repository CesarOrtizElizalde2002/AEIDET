
<?php
include '../MODELO/asignar_docente_proyecto.php';

if (isset($_GET['search']) && isset($_GET['id_proyecto'])) {
    $search = $_GET['search'];
    $id_proyecto = $_GET['id_proyecto'];

    $docentes = obtenerDocentesAsignados($id_proyecto, $search);

    foreach ($docentes as $docente) {
        echo "<tr>
                <td>".$docente['nombre']."</td>
                <td>".$docente['apellido_paterno']."</td>
                <td>".$docente['apellido_materno']."</td>
                <td>".$docente['usuario']."</td>
                <td>ASIGNADO A: ".$docente['asignado']."</td>
                <td>
                    <a href='../CONTROLADOR/asignar_docente_proyecto.php?id=".$docente['id']."&id_proyecto=".$id_proyecto."' class='btn-pequeno btn-asignar_asesor' onclick='return confirm(\"¿Estás seguro que deseas asignar a este docente?\");'>ASIGNAR</a>

                                <a href='../MODELO/eliminar_docente_proyecto_cat_profesor.php?id=".$docente['id']."&id_proyecto=".$id_proyecto."' class='btn-pequeno btn-eliminar_asesor' onclick='return confirm(\"¿Estás seguro que deseas eliminar a este docente del proyecto?\");'>SALIR PROYECTO</a>


                </td>
              </tr>";
    }
}
?>
