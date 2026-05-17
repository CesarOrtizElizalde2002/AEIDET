<?php
session_start();
require_once('../MODELO/conexion.php');

// Activar excepciones de MySQL
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cct = trim($_POST['cct']);
    $nombre = trim($_POST['nombre_Insti']);
    $acronimo = trim($_POST['acronimo']);
    $direccion = trim($_POST['direccion'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $estado = $_POST['estado'] ?? 'activa';

    // ✔ Validación de campos requeridos (servidor)
    if ($cct === "" || $nombre === "" || $acronimo === "" || $direccion === "") {
        header("Location: ../VISTA/registros/registrar_institucion.php?error=vacios");
        exit;
    }

    try {
        // INSERT
        $sql = "INSERT INTO instituciones (cct, nombre_Insti, acronimo, direccion, telefono, estado) 
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssssss", $cct, $nombre, $acronimo, $direccion, $telefono, $estado);
        $stmt->execute();
        $stmt->close();

        header("Location: ../VISTA/registros/registrar_institucion.php?ok=1");
        exit;

    } catch (mysqli_sql_exception $e) {

        // 1062 → dato duplicado
        if ($e->getCode() == 1062) {
            header("Location: ../VISTA/registros/registrar_institucion.php?error=cct");
            exit;
        }

        // otro error
        header("Location: ../VISTA/registros/registrar_institucion.php?error=otro");
        exit;
    }
}
?>
