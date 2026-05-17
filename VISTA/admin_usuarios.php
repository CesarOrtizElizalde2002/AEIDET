<?php
// Inicia sesión al inicio
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🚫 Evitar caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// ✅ Verificar sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}

include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_local.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Usuarios</title>
    <link rel="stylesheet" href="../ESTILO/estilo_admin_usuario.css"> 
    <!-- Framework gob.mx -->
    <link href="https://framework-gb.cdn.gob.mx/assets/styles/main.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1; /* ocupa todo el espacio y empuja el footer */
            padding: 40px 20px;
            display: block; /* arranca debajo de la cabecera */
        }
        footer {
            width: 100%;   /* ocupa todo el ancho */
            margin-top: auto; /* se queda al fondo */
            display: block;
            clear: both;
        }
    </style>
</head>
<body>

<main>
    <h1>ADMINISTRADOR DE USUARIOS</h1>

    <div class="galeria">
        <div class="contenedor">
            <img src="../IMAGENES/administrador.png" alt="Administrador">
            <div class="boton">
                <a href="../VISTA/mostrar/mostrar_administradores.php">ADMINISTRADORES</a>
            </div>
        </div>

        <div class="contenedor">
            <img src="../IMAGENES/profesor.png" alt="Profesores">
            <div class="boton">
                <a href="../VISTA/mostrar/mostrar_profesores.php">PROFESORES</a>
            </div>
        </div>

        <div class="contenedor">
            <img src="../IMAGENES/alumnos.png" alt="Alumnos">
            <div class="boton">
                <a href="../VISTA/mostrar/mostrar_alumnos.php">ALUMNOS</a>
            </div>
        </div>
    </div>
</main>

<!-- PIE DE PÁGINA oficial gob.mx -->
<footer>
    <script src="https://framework-gb.cdn.gob.mx/gobmx.js"></script>
</footer>

</body>
</html>
