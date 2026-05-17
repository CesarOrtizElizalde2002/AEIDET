<?php
require_once("../MODELO/conexion.php");

$q = isset($_GET['q']) ? $_GET['q'] : "";
$estado = isset($_GET['estado']) ? $_GET['estado'] : "";

$sql = "SELECT * FROM instituciones WHERE 1";

// Filtro texto
if ($q !== "") {
    $q = mysqli_real_escape_string($conexion, $q);
    $sql .= " AND (nombre_Insti LIKE '%$q%' OR acronimo LIKE '%$q%' OR CCT LIKE '%$q%')";
}

// Filtro estado
if ($estado !== "") {
    $estado = mysqli_real_escape_string($conexion, $estado);
    $sql .= " AND estado = '$estado'";
}

$sql .= " ORDER BY acronimo ASC";

$resultado = mysqli_query($conexion, $sql);

if (mysqli_num_rows($resultado) > 0) {
    while ($ins = mysqli_fetch_assoc($resultado)) {

        echo "<tr>
            <td>{$ins['cct']}</td>
            <td>{$ins['acronimo']}</td>
            <td>{$ins['nombre_Insti']}</td>
            <td>{$ins['direccion']}</td>
            <td>{$ins['telefono']}</td>
            <td>{$ins['estado']}</td>
            <td>
                <a href='ver_detalles_insti.php?cct={$ins['cct']}' class='btn-ver'>Ver</a>
                <a href='../modificar/modificar_institucion.php?cct={$ins['cct']}' class='btn-editar'>Editar</a>
                <a href='../../CONTROLADOR/eliminar_institucion.php?cct={$ins['cct']}' class='btn-eliminar'>Eliminar</a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='7'><b>No se encontraron instituciones.</b></td></tr>";
}
