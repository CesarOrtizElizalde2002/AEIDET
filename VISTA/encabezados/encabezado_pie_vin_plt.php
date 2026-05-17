<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/usuarios_modelo.php');

// Verificar si hay una sesión y un usuario conectado
if (isset($_SESSION['usuario'])) {
    $nombreUsuario = $_SESSION['usuario'];
    $infoUsuario = obtenerNombreApellido($conexion, $nombreUsuario);
}

// ================================================
//   OBTENER NOMBRE Y ACRÓNIMO DE LA INSTITUCIÓN
// ================================================
$nombreInstitucion = "Sin institución";
$acronimoInstitucion = "";

if (isset($_SESSION['id_institucion']) && $_SESSION['rol'] != 7) { // NO vinculador institucional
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
} else if (isset($_SESSION['rol']) && $_SESSION['rol'] == 7) {
    // VINCULADOR INSTITUCIONAL
    $nombreInstitucion = "VINCULADOR";
    $acronimoInstitucion = "INSTITUCIONAL";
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
            <a class="navbar-brand" href="/cet/VISTA/dashboard/vin_plt.php">
                <?= htmlspecialchars($acronimoInstitucion." ".$nombreInstitucion) ?>
            </a>
        </div>

        <div class="collapse navbar-collapse" id="subenlaces">
            <ul class="nav navbar-nav navbar-right">
                <li><a href="javascript:history.back()" title="Regresar"><i class="fas fa-arrow-left"></i> VOLVER</a></li>

                <!-- MENÚ DE INSTITUCIONES -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">INSTITUCIONES <span class="caret"></span></a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="/cet/VISTA/registros/registrar_institucion.php">REGISTRAR INSTITUCIONES</a></li>
                        <li class="divider"></li>
                        <li><a href="/cet/VISTA/mostrar/mostrar_instituciones.php">INSTITUCIONES</a></li>
                    </ul>
                </li>

                <!-- MENÚ DE PROYECTOS -->
                <li><a href="/cet/VISTA/mostrar/mostrar_proyectos_fases.php">PROYECTOS</a></li>

                <!-- USUARIOS -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">USUARIOS <span class="caret"></span></a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="/cet/VISTA/registros/registro_admin_local.php">REGISTRAR ADMINISTRADORES</a></li>
                        <li class="divider"></li>
                        <li><a href="/cet/VISTA/mostrar/mostrar_usuarios_global.php">ADMINISTRAR USUARIOS</a></li>
                    </ul>
                </li>

                <!-- MENÚ PDF -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
                        <i class="fas fa-file-pdf" style="color:#bc955c;"></i> PDF <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="/cet/pdf/inst_global.php">Instituciones</a></li>
                        <li><a href="/cet/pdf/cali_proyecto.php">Proyectos</a></li>
                        <li><a href="/cet/pdf/usuarios.php">Usuarios</a></li>
                        <li class="divider"></li>
                        <li><a href="/cet/VISTA/pdf/pdf_personalizado.php">Selección personalizada</a></li>
                    </ul>
                </li>

                <!-- NOMBRE DEL USUARIO -->
                <?php if (isset($infoUsuario)): ?>
                    <li>
                        <p class="navbar-text" style="color: #fff; margin-top: 15px;">
                            <?= htmlspecialchars($infoUsuario["nombre"]) . " " . htmlspecialchars($infoUsuario["apellido_paterno"]) ?>
                        </p>
                    </li>
                <?php endif; ?>

                <!-- CERRAR SESIÓN -->
                <li><a href="/cet/MODELO/logout.php" class="logout-btn" title="Cerrar sesión">
                    <i class="fas fa-power-off" style="color: red;"></i></a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- CONTENIDO PRINCIPAL -->
<main>
    <!-- Aquí va el contenido del dashboard vinculador institucional -->
</main>

<!-- PIE DE PÁGINA (Gobierno de México) -->
<script src="https://framework-gb.cdn.gob.mx/gobmx.js"></script>

</body>
</html>
