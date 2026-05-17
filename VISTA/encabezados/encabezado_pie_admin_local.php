<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/usuarios_modelo.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['usuario'])) {
    $nombreUsuario = $_SESSION['usuario'];
    $infoUsuario = obtenerNombreApellido($conexion, $nombreUsuario);
}

$nombreInstitucion = "Sin institución";
$acronimoInstitucion = "";

if (isset($_SESSION['id_institucion']) && $_SESSION['rol'] != 1) {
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
} else if (isset($_SESSION['rol']) && $_SESSION['rol'] == 1) {
    $nombreInstitucion = "Administración General";
    $acronimoInstitucion = "ADMIN";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="/favicon.ico" rel="shortcut icon">
    <!-- Framework gob.mx -->
    <link href="https://framework-gb.cdn.gob.mx/assets/styles/main.css" rel="stylesheet">
    <script src="https://framework-gb.cdn.gob.mx/gobmx.js"></script>
    <!-- Iconos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="/cet/ESTILO/barranav.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-inverse sub-navbar navbar-fixed-top">
    <div class="container">
        <div class="navbar-header">
            <a class="navbar-brand" href="/cet/VISTA/dashboard/admin.php">
                <?= htmlspecialchars($acronimoInstitucion) ?>
            </a>
        </div>
        <div class="collapse navbar-collapse" id="subenlaces">
            <ul class="nav navbar-nav navbar-right">
                <li><a href="javascript:history.back()" title="Regresar"><i class="fas fa-arrow-left"></i> VOLVER</a></li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">PROYECTOS <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="/cet/VISTA/registros/registrar_proyectos.php">REGISTRAR PROYECTOS</a></li>
                        <li class="divider"></li>
                        <li><a href="/cet/VISTA/vista_proyecto_admin.php">CATEGORÍA ALUMNOS</a></li>
                        <li><a href="/cet/VISTA/vista_proyecto_profesores.php">CATEGORÍA PROFESORES</a></li>
                        <li class="divider"></li>
                        <li><a href="/cet/VISTA/historial_proyectos.php">HISTORIAL</a></li>
                    </ul>
                </li>
                <li><a href="/cet/EVENTOS/eventos.php">EVENTOS</a></li>
                <li><a href="/cet/VISTA/biblioteca/biblioteca_virtual.php">BIBLIOTECA VIRTUAL</a></li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">USUARIOS <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="/cet/VISTA/registros/registro_usuarios.php">CREAR USUARIOS NUEVOS</a></li>
                        <li class="divider"></li>
                        <li><a href="/cet/VISTA/admin_usuarios.php">ADMINISTRAR USUARIOS</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fas fa-file-pdf" style="color:#bc955c;"></i> PDF <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="/cet/pdf/inst_local.php">Proyectos</a></li>
                        <li><a href="/cet/pdf/usuarios.php">Usuarios</a></li>
                        <li class="divider"></li>
                        
                    </ul>
                </li>
                <?php if (isset($infoUsuario)): ?>
                    <li>
                        <p class="navbar-text" style="color: #fff; margin-top: 15px;">
                            <?= htmlspecialchars($infoUsuario["nombre"]) . " " . htmlspecialchars($infoUsuario["apellido_paterno"]) ?>
                        </p>
                    </li>
                <?php endif; ?>
                <li><a href="/cet/MODELO/logout.php" class="logout-btn" title="Cerrar sesión">
                    <i class="fas fa-power-off" style="color: red;"></i></a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- CONTENIDO PRINCIPAL -->
<main>
    <!-- Aquí va tu contenido -->
</main>

<!-- PIE DE PÁGINA oficial gob.mx -->
<script src="https://framework-gb.cdn.gob.mx/gobmx.js"></script>

</body>
</html>
