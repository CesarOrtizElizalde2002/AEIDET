<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}   
// 🚫 Evitar que el navegador guarde la página en caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/usuarios_modelo.php');

// Verificar si hay una sesión y un usuario conectado
if (isset($_SESSION['usuario'])) {
    $nombreUsuario = $_SESSION['usuario'];
    $id_usuario = $_SESSION['id_usuario'] ?? null;
    $infoUsuario = obtenerNombreApellido($conexion, $nombreUsuario);
}

// ================================================
//   OBTENER NOMBRE Y ACRÓNIMO DE LA INSTITUCIÓN
// ================================================
$nombreInstitucion = "Sin institución";
$acronimoInstitucion = "";

if (isset($_SESSION['id_institucion']) && $_SESSION['rol'] != 2) { // NO docente
    $idIns = $_SESSION['id_institucion'];

    $sql = "SELECT nombre_Insti, acronimo FROM instituciones WHERE cct = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $idIns);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($fila = $resultado->fetch_assoc()) {
        $nombreInstitucion = $fila['nombre_Insti'];
        $acronimoInstitucion = $fila['acronimo'];
    }
} else if (isset($_SESSION['rol']) && $_SESSION['rol'] == 2) {
    // DOCENTE
    $nombreInstitucion = "Administración General";
    $acronimoInstitucion = "DOCENTE";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <!-- CSS -->
    <link href="/favicon.ico" rel="shortcut icon">
    <link href="https://framework-gb.cdn.gob.mx/assets/styles/main.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="/cet/ESTILO/barranav.css" rel="stylesheet">
    <style>
        /* Sticky footer layout */
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1; /* ocupa todo el espacio entre navbar y footer */
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-inverse sub-navbar navbar-fixed-top">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#subenlaces">
                <span class="sr-only">Interruptor de Navegación</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <!-- INSTITUCIÓN DINÁMICA -->
            <a class="navbar-brand" href="/cet/VISTA/dashboard/profesor.php">
                <?= htmlspecialchars($acronimoInstitucion) ?>
            </a>
        </div>
        <div class="collapse navbar-collapse" id="subenlaces">
            <ul class="nav navbar-nav navbar-right">
                <li><a href="javascript:history.back()" title="Regresar"><i class="fas fa-arrow-left"></i> VOLVER</a></li>

                <!-- MENÚ DE PROYECTOS -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
                        PROYECTOS <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="/cet/VISTA/mostrar/mostrar_proyectos_profesores.php">PROYECTOS COMO ASESOR</a></li>
                        <li class="divider"></li>
                        <li><a href="/cet/VISTA/mostrar/mostrar_proyectos_mod_profesores.php">PROYECTO A DESARROLLAR</a></li> 
                    </ul>
                </li>

                <li><a href="/cet/EVENTOS/eventos_profesor.php">EVENTOS</a></li>
                <li><a href="/cet/VISTA/biblioteca/biblioteca_inter_docente.php">BIBLIOTECA VIRTUAL</a></li>

                <!-- MENÚ PDF -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
                        <i class="fas fa-file-pdf" style="color:#bc955c;"></i> PDF <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="/cet/pdf/proyec_doc.php">Proyectos</a></li>
                    </ul>
                </li>

                <!-- NOMBRE DEL USUARIO -->
                <?php if ($infoUsuario): ?>
                <li>
                    <p class="navbar-text" style="color: #fff; margin-top: 15px;">
                        <?= htmlspecialchars($infoUsuario["nombre"]) . ' ' . htmlspecialchars($infoUsuario["apellido_paterno"]) ?>
                    </p>
                </li>
                <?php endif; ?>

                <!-- CERRAR SESIÓN -->
                <li>
                    <a href="/cet/MODELO/logout.php" class="logout-btn" title="Cerrar sesión">
                        <i class="fas fa-power-off" style="color: red;"></i>
                    </a>
                </li>
            </ul>
        </div>           
    </div>
</nav>

<!-- CONTENIDO PRINCIPAL -->
<main>
    <!-- Aquí va el contenido del dashboard docente -->
</main>

<!-- PIE DE PÁGINA (Gobierno de México) -->
<script src="https://framework-gb.cdn.gob.mx/gobmx.js"></script>

</body>
</html>
