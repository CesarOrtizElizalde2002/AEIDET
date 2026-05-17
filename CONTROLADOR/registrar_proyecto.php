<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    echo "Usuario no identificado.";
    exit;
}

require_once '../MODELO/ProyectosAlidet.php';
require_once '../MODELO/conexion.php';

// Instanciamos el modelo
$proyectosModel = new ProyectosAlidet($conexion);

// Obtenemos los datos del formulario
$datos = [
    'foreg' => $_SESSION['id_usuario'] ?? 0,
    'nombre' => strtoupper($_POST['nombre_proyecto'] ?? ''),
    'segm' => strtoupper($_POST['segm'] ?? ''),
    'estado_id' => $_POST['estado_id'] ?? 1,
    'plantel_id' => $_POST['plantel_id'] ?? 1,
    'modalidad_id' => $_POST['modalidad_id'] ?? 1,
    'categoria_id' => $_POST['categoria_id'] ?? 1,
    'linea_id' => $_POST['linea_id'] ?? 1,
    'objetivo' => strtoupper($_POST['objetivo'] ?? ''),

    // Alumnos, por defecto vacíos
    'nomaut1' => strtoupper($_POST['alumno1_nombre'] ?? ''),
    'emailautor1' => $_POST['alumno1_correo'] ?? '',
    'telautor1' => $_POST['alumno1_telefono'] ?? '',
    'dirautor1' => '',
    'genautor1_id' => 1,

    'nomaut2' => '',
    'emailautor2' => '',
    'telautor2' => '',
    'dirautor2' => '',
    'genautor2_id' => 1,

    'nomaut3' => '',
    'emailautor3' => '',
    'telautor3' => '',
    'dirautor3' => '',
    'genautor3_id' => 1,

    'nomaut4' => '',
    'emailautor4' => '',
    'telautor4' => '',
    'dirautor4' => '',
    'genautor4_id' => 1,

    // Asesor Técnico
    'asetec' => strtoupper($_POST['asetec'] ?? ''),
    'procasetec' => $_POST['procasetec'] ?? '',
    'nivacaasetec' => $_POST['nivacaasetec'] ?? '',
    'emailasetec' => $_POST['emailasetec'] ?? '',
    'genasetec_id' => $_POST['genasetec_id'] ?? 1,
    'telasetec' => $_POST['telasetec'] ?? '',
    'dirasetec' => $_POST['dirasetec'] ?? '',

    // Asesor Metodológico
    'asemet' => strtoupper($_POST['asemet'] ?? ''),
    'procasemet' => $_POST['procasemet'] ?? '',
    'nivacaasemet' => $_POST['nivacaasemet'] ?? '',
    'emailasemet' => $_POST['emailasemet'] ?? '',
    'genasemet_id' => $_POST['genasemet_id'] ?? 1,
    'telasemet' => $_POST['telasemet'] ?? '',
    'dirasemet' => $_POST['dirasemet'] ?? '',

    // Áreas
    'area1_id' => $_POST['area1_id'] ?? 0,
    'area2_id' => $_POST['area2_id'] ?? 0,
    'area3_id' => $_POST['area3_id'] ?? 0,
    'area4_id' => $_POST['area4_id'] ?? 0,

    // Datos del registro
    'nomreg' => $_SESSION['usuario'] ?? '',
    'cargoreg' => $_POST['cargoreg'] ?? '',
    'telreg' => $_POST['telreg'] ?? '',
    'emailreg' => $_POST['emailreg'] ?? '',
    'descarga' => $_POST['descarga'] ?? ''
];

// Solo llenar los alumnos que realmente tienen datos
for ($i = 2; $i <= 4; $i++) {
    if (!isset($_POST["alumno{$i}_nombre"]) || empty(trim($_POST["alumno{$i}_nombre"]))) {
        $datos["nomaut{$i}"] = '';
        $datos["emailautor{$i}"] = '';
        $datos["telautor{$i}"] = '';
        $datos["dirautor{$i}"] = '';
        $datos["genautor{$i}_id"] = 1;
    } else {
        $datos["nomaut{$i}"] = strtoupper($_POST["alumno{$i}_nombre"]);
        $datos["emailautor{$i}"] = $_POST["alumno{$i}_correo"];
        $datos["telautor{$i}"] = $_POST["alumno{$i}_telefono"];
        $datos["dirautor{$i}"] = '';
        $datos["genautor{$i}_id"] = 1;
    }
}

// Llamamos al modelo
$resultado = $proyectosModel->registrarProyecto($datos);

if ($resultado === true) {
    // Redirección según categoría
    $categoria = $_POST['categoria_id'] ?? '';
    if ($categoria == 1) { // Alumno
        header("Location: ../VISTA/vista_proyecto_admin.php");
    } else {
        header("Location: ../VISTA/vista_proyecto_profesores.php");
    }
    exit;
} else {
    echo "<h3>Error al registrar el proyecto:</h3><p>{$resultado}</p>";
}
?>
