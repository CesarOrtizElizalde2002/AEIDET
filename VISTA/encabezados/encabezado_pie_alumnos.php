<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/usuarios_modelo.php');

// Verificar si hay una sesión y un usuario conectado
$infoUsuario = null;
if (isset($_SESSION['usuario'])) {
    $nombreUsuario = $_SESSION['usuario'];
    $infoUsuario = obtenerNombreApellido($conexion, $nombreUsuario);
}

// ================================================
//   OBTENER NOMBRE Y ACRÓNIMO DE LA INSTITUCIÓN
// ================================================
$nombreInstitucion = "Sin institución";
$acronimoInstitucion = "";

if (isset($_SESSION['id_institucion']) && $_SESSION['rol'] != 3) { // NO alumno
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
} else if (isset($_SESSION['rol']) && $_SESSION['rol'] == 3) {
    // ALUMNO
    $nombreInstitucion = "Alumno";
    $acronimoInstitucion = "ALUMNO";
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
            <a class="navbar-brand" href="/cet/VISTA/dashboard/alumnos.php">
                <?= htmlspecialchars($acronimoInstitucion) ?>
            </a>
        </div>
        <div class="collapse navbar-collapse" id="subenlaces">
            <ul class="nav navbar-nav navbar-right">
                <li><a href="javascript:history.back()" title="Regresar"><i class="fas fa-arrow-left"></i> VOLVER</a></li>

                <li><a href="/cet/VISTA/mostrar/mostrar_proyectos_alumnos.php">PROYECTOS</a></li>
                <li><a href="/cet/EVENTOS/eventos_profe_alumnos.php">EVENTOS</a></li>
                <li><a href="/cet/VISTA/biblioteca/biblioteca_inter_alumno.php">BIBLIOTECA VIRTUAL</a></li>

                <!-- MENÚ PDF -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
                        <i class="fas fa-file-pdf" style="color:#bc955c;"></i> REPORTES <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="/cet/pdf/alumno.php">MI REPORTE GENERAL</a></li>
                    </ul>
                </li>

                <!-- NOMBRE DEL USUARIO -->
                <?php if (!empty($infoUsuario) && isset($infoUsuario["nombre"], $infoUsuario["apellido_paterno"])): ?>
                    <li><p class="navbar-text" style="color: #fff; margin-top: 10px;">
                        <?= htmlspecialchars($infoUsuario["nombre"]) . ' ' . htmlspecialchars($infoUsuario["apellido_paterno"]) ?>
                    </p></li>
                <?php endif; ?>

                <!-- CERRAR SESIÓN -->
                <li><a href="/cet/MODELO/logout.php" class="logout-btn" title="Cerrar sesión">
                    <i class="fas fa-power-off" style="color: red;"></i></a></li>
            </ul>
        </div>           
    </div>
</nav>

<!-- CONTENIDO PRINCIPAL -->
<main>
    <!-- Aquí va el contenido del dashboard alumno -->
</main>

<!-- PIE DE PÁGINA (Gobierno de México) -->
<script src="https://framework-gb.cdn.gob.mx/gobmx.js"></script>

</body>
</html>
