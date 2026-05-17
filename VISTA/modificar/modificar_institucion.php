<?php
session_start();
require_once("../../MODELO/conexion.php");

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
    case 8: // PRES AEIDET (ajusta al valor real en tu BD)
        include_once("../encabezados/encabezado_pie_pres_AEIDET.php");
        break;
    case 9: // PRES ALIDET (ajusta al valor real en tu BD)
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
    <title>Editar Institución</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_reg_proyectoss.css">
</head>

<body>
<br><br><br><br>

<h2>Editar Institución</h2>

<form action="../../CONTROLADOR/editar_institucion.php" method="POST">

    <input type="hidden" name="cct" value="<?= $inst['cct'] ?>">

    <label>Acrónimo</label>
    <input type="text" name="acronimo" required value="<?= $inst['acronimo'] ?>">

    <label>Nombre de la Institución</label>
    <input type="text" name="nombre_Insti" required value="<?= $inst['nombre_Insti'] ?>">

    <label>Dirección</label>
    <input type="text" name="direccion" required value="<?= $inst['direccion'] ?>">

    <label>Teléfono</label>
    <input type="text" name="telefono" required value="<?= $inst['telefono'] ?>">

    <label>Estado</label>
    <select name="estado" required>
        <option value="activa"     <?= $inst['estado']=='ACTIVA' ? 'selected':'' ?>>ACTIVA</option>
        <option value="inactiva"   <?= $inst['estado']=='INACTIVA' ? 'selected':'' ?>>INACTIVA</option>
    </select>

    <br><br>

    <button type="submit" class="btn-guardar">Guardar Cambios</button>
    <a href="../mostrar/mostrar_instituciones.php" class="btn-volver">Cancelar</a>

</form>

</body>
</html>
