<?php
include_once("../MODELO/conexion.php");
session_start();

if (!isset($_POST['usuario']) || !isset($_POST['contrasena'])) {
    header("Location: ../index.php?error=credenciales");
    exit;
}

$usuario = trim($_POST['usuario']);
$contrasenaIngresada = trim($_POST['contrasena']);

// Buscar usuario
$consulta = "SELECT id, usuario, contrasena, id_rol, id_institucion 
             FROM usuarios 
             WHERE usuario=? LIMIT 1";

$stmt = $conexion->prepare($consulta);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$stmt->bind_result($id, $nombre_usuario, $hashGuardado, $id_rol, $id_institucion);

if ($stmt->fetch()) {

    // Verificación de contraseña hash
    if (password_verify($contrasenaIngresada, $hashGuardado)) {

        // Guardar datos en la sesión
        $_SESSION['id_usuario']     = $id;
        $_SESSION['usuario']        = $nombre_usuario;
        $_SESSION['rol']            = $id_rol;          // numérico
        $_SESSION['id_institucion'] = $id_institucion;  // súper importante

        // Redirecciones según rol
        switch ($id_rol) {

            case 1: // Admin institucional
                header("Location: ../VISTA/dashboard/admin.php");
                exit;

            case 2: // Profesor
                header("Location: ../VISTA/dashboard/profesor.php");
                exit;

            case 3: // Alumno
                header("Location: ../VISTA/dashboard/alumnos.php");
                exit;

            case 4: // SUPERADMIN (admin de todos los CETis)
                header("Location: ../VISTA/dashboard/superAdmin.php");
                exit;

            case 5: // SUPERADMIN (admin de todos los CETis)
                header("Location: ../VISTA/dashboard/vin_estatal.php");
                exit;
            
            case 6: // SUPERADMIN (admin de todos los CETis)
                header("Location: ../VISTA/dashboard/pres_AEIDET.php");
                exit;
            case 7: // SUPERADMIN (admin de todos los CETis)
                header("Location: ../VISTA/dashboard/vin_plt.php");
                exit;
            case 8: // SUPERADMIN (admin de todos los CETis)
                header("Location: ../VISTA/dashboard/pres_ALIDET.php");
                exit;
            


            default:
                header("Location: ../index.php?error=rol_desconocido");
                exit;
        }

    } else {
        // Contraseña incorrecta
        header("Location: ../index.php?error=credenciales");
        exit;
    }

} else {
    // Usuario no encontrado
    header("Location: ../index.php?error=credenciales");
    exit;
}

$stmt->close();
$conexion->close();
?>
