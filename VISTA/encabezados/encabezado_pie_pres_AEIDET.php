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

// ================================================
//   OBTENER NOMBRE Y ACRÓNIMO SEGÚN ROL
// ================================================
$nombreInstitucion = "Sin institución";
$acronimoInstitucion = "";

switch ($_SESSION['rol']) {
    case 1: // ALIDET
        $nombreInstitucion = "ALIDET";
        $acronimoInstitucion = "ALIDET";
        break;
    case 2: // AIDET
        $nombreInstitucion = "AIDET";
        $acronimoInstitucion = "AIDET";
        break;
    case 3: // GLOBAL
        $nombreInstitucion = "GLOBAL";
        $acronimoInstitucion = "GLOBAL";
        break;
    case 4: // VINCULADOR
        $nombreInstitucion = "VINCULADOR";
        $acronimoInstitucion = "VINCULADOR";
        break;
    case 6: // PRESIDENTE AEIDET
        $nombreInstitucion = "AEIDET";
        $acronimoInstitucion = "PRESIDENTE";
        break;
    case 8: // SUPERADMIN
        $nombreInstitucion = "ALIDET";
        $acronimoInstitucion = "PRESIDENTE";
        break;
    default:
        if (isset($_SESSION['id_institucion'])) {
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
        }
        break;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="/favicon.ico" rel="shortcut icon">
    <link href="https://framework-gb.cdn.gob.mx/assets/styles/main.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://framework-gb.cdn.gob.mx/gobmx.js"></script>
    <link href="/cet/ESTILO/barranav.css" rel="stylesheet">
    <style>
        .modal { display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.6); }
        .modal-content { background:#fff; margin:10% auto; padding:20px; border-radius:5px; width:80%; max-width:800px; }
        .modal-header, .modal-footer { padding:10px; border-bottom:1px solid #ddd; }
        .modal-footer { border-top:1px solid #ddd; text-align:right; }
        .close { float:right; font-size:20px; cursor:pointer; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-inverse sub-navbar navbar-fixed-top">
    <div class="container">
        <div class="navbar-header">
            <a class="navbar-brand" href="/cet/VISTA/dashboard/pres_AEIDET.php">
                <?= htmlspecialchars($acronimoInstitucion." ".$nombreInstitucion) ?>
            </a>
        </div>

        <div class="collapse navbar-collapse" id="subenlaces">
            <ul class="nav navbar-nav navbar-right">
                <li><a href="javascript:history.back()" title="Regresar"><i class="fas fa-arrow-left"></i> VOLVER</a></li>

                <!-- MENÚ DE INSTITUCIONES -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">INSTITUCIONES <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="/cet/VISTA/registros/registrar_institucion.php">REGISTRAR INSTITUCIONES</a></li>
                        <li class="divider"></li>
                        <li><a href="/cet/VISTA/mostrar/mostrar_instituciones.php">INSTITUCIONES</a></li>
                    </ul>
                </li>

                <!-- MENÚ DE PROYECTOS -->
                <li><a href="/cet/VISTA/mostrar/mostrar_proyectos_fases.php">PROYECTOS</a></li>

                <!-- MENÚ DE USUARIOS -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">USUARIOS <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="/cet/VISTA/registros/registro_admin_local.php">REGISTRAR ADMINISTRADORES</a></li>
                        <li class="divider"></li>
                        <li><a href="/cet/VISTA/mostrar/mostrar_usuarios_global.php">ADMINISTRAR USUARIOS</a></li>
                    </ul>
                </li>

                <!-- MENÚ PDF -->
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="fas fa-file-pdf" style="color:#bc955c;"></i> PDF <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="/cet/pdf/inst_global.php">Instituciones</a></li>
                        <li><a href="/cet/pdf/cali_proyecto.php">Proyectos</a></li>
                        <li class="divider"></li>
                        <!-- Enlace que abre el modal -->
                        <li><a href="#" onclick="document.getElementById('modalPersonalizado').style.display='block'">Selección personalizada</a></li>
                    </ul>
                </li>

                <!-- NOMBRE DEL USUARIO -->
                <?php if (isset($infoUsuario)): ?>
                    <li><p class="navbar-text" style="color: #fff; margin-top: 15px;"><?= htmlspecialchars($infoUsuario["nombre"]." ".$infoUsuario["apellido_paterno"]) ?></p></li>
                <?php endif; ?>

                <!-- CERRAR SESIÓN -->
                <li><a href="/cet/MODELO/logout.php" class="logout-btn" title="Cerrar sesión"><i class="fas fa-power-off" style="color: red;"></i></a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Modal -->
<div id="modalPersonalizado" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <span class="close" onclick="document.getElementById('modalPersonalizado').style.display='none'">&times;</span>
      <h4>Reporte Personalizado</h4>
    </div>
    <div class="modal-body">
      <?php include($_SERVER['DOCUMENT_ROOT'].'/cet/pdf/form_pdf.php'); ?>
    </div>
    <div class="modal-footer">
      <button onclick="document.getElementById('modalPersonalizado').style.display='none'">Cerrar</button>
    </div>
  </div>
</div>

<script>
  window.onclick = function(event) {
    var modal = document.getElementById('modalPersonalizado');
    if (event.target == modal) {
      modal.style.display = "none";
    }
  }
</script>

</body>
</html>
