<?php
// Datos reales que debes obtener en el panel de Hostinger -> Bases de datos MySQL
$host     = "localhost"; // En Hostinger suele ser 'localhost'
$usuario  = "u347730137_cetis"; // Usuario MySQL que creaste en Hostinger
$password = "TU_PASSWORD_REAL"; // Contraseña que asignaste al usuario
$bd       = "u347730137_cetis"; // Nombre exacto de la base de datos

$conexion = mysqli_connect($host, $usuario, $password, $bd);

// Verificar conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Configurar charset
$conexion->set_charset("utf8mb4");
?>
