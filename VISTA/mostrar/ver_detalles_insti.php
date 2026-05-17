<?php
session_start();
require_once("../../MODELO/conexion.php");

// Validar CCT recibido
if (!isset($_GET['cct'])) {
    echo "Error: No se especificó la institución.";
    exit;
}

$cct = mysqli_real_escape_string($conexion, $_GET['cct']);

$sql = "SELECT * FROM instituciones WHERE cct = '$cct'";
$resultado = mysqli_query($conexion, $sql);

if (mysqli_num_rows($resultado) === 0) {
    echo "La institución no existe.";
    exit;
}

$inst = mysqli_fetch_assoc($resultado);

// ✅ Incluir encabezados según rol
switch ($_SESSION['rol']) {
    case 4: // SUPERADMIN
        include_once("../encabezados/encabezado_pie_admin_global.php");
        break;
    case 5: // VINCULADOR ESTATAL
        include_once("../encabezados/encabezado_pie_vin_estatal.php");
        break;
    case 7: // VINCULADOR PTL
        include_once("../encabezados/encabezado_pie_vin_plt.php");
        break;
    case 6: // PRES AEIDET (ajusta al valor real en tu BD)
        include_once("../encabezados/encabezado_pie_pres_AEIDET.php");
        break;
    case 8: // PRES ALIDET (ajusta al valor real en tu BD)
        include_once("../encabezados/encabezado_pie_pres_ALIDET.php");
        break;
    default:
        // ADMIN LOCAL u otros roles con institución
        if (isset($_SESSION['id_institucion'])) {
            include_once("../encabezados/encabezado_pie_admin_local.php");
        }
        break;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles de la Institución</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_detalle.css">
</head>

<body>
<br><br><br><br>

<h2>Detalles de la Institución</h2>

<div class="card">

    <p><strong>CCT:</strong> <?= $inst["cct"] ?></p>
    <p><strong>Acrónimo:</strong> <?= $inst["acronimo"] ?></p>
    <p><strong>Nombre:</strong> <?= $inst["nombre_Insti"] ?></p>
    <p><strong>Dirección:</strong> <?= $inst["direccion"] ?></p>
    <p><strong>Teléfono:</strong> <?= $inst["telefono"] ?></p>
    <p><strong>Estado:</strong> <?= $inst["estado"] ?></p>

</div>

<br>

<a href="../modificar/modificar_institucion.php?cct=<?= $inst['cct'] ?>" class="btn-editar">Editar</a>

</body>
</html>
