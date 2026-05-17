
<?php
include '../MODELO/asignar_asesor_cat_profesor.php';

if (isset($_GET['search']) && isset($_GET['id_proyecto'])) {
    $search = $_GET['search'];
    $id_proyecto = $_GET['id_proyecto'];

    $asesores = obtenerAsesores($id_proyecto, $search);

    foreach ($asesores as $asesor) {
        echo "<tr>
                <td>".$asesor['nombre']."</td>
                <td>".$asesor['apellido_paterno']."</td>
                <td>".$asesor['apellido_materno']."</td>
                <td>".$asesor['usuario']."</td>
                <td>ASIGNADO A: ".$asesor['asignado']."</td>
                <td>
                    <a href='../CONTROLADOR/asignar_asesor_proyecto_cat_profesor.php?id=".$asesor['id']."&id_proyecto=".$id_proyecto."' class='btn-pequeno btn-asignar_asesor' onclick='return confirm(\"¿Estás seguro que deseas asignar a este asesor?\");'>ASIGNAR</a>
                    <a href='../MODELO/eliminar_asesor_proyecto_cat_profesor.php?id=".$asesor['id']."&id_proyecto=".$id_proyecto."' class='btn-pequeno btn-eliminar_asesor' onclick='return confirm(\"¿Estás seguro que deseas eliminar a este asesor del proyecto?\");'>SALIR PROYECTO</a>
                </td>
              </tr>";
    }
}
?>
