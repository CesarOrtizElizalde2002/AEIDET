<?php
session_start();
include_once("../MODELO/registrar_usuarios.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre           = $_POST['nombre'];
    $apellido_paterno = $_POST['apellido_paterno'];
    $apellido_materno = $_POST['apellido_materno'];
    $usuario          = $_POST['usuario'];
    $correo           = $_POST['correo'];
    $contraseña       = $_POST['contraseña'];
    $id_rol           = $_POST['id_rol'];

    // Encriptar la contraseña
    $contrasenaEnrypt = password_hash($contraseña, PASSWORD_DEFAULT);

    // ✅ Determinar institución según el rol del que registra
    if (isset($_SESSION['rol'])) {
        if ($_SESSION['rol'] == 1) {
            // ADMIN LOCAL: fuerza su propia institución
            $id_institucion = $_SESSION['id_institucion'];

        } elseif ($_SESSION['rol'] == 4) {
            // SUPERADMIN: puede elegir institución desde el formulario
            $id_institucion = $_POST['id_institucion'] ?? null;

        } elseif ($_SESSION['rol'] == 5 || $_SESSION['rol'] == 6) {
            // Vinculador Estatal y Pres AEIDET: también usan su propia institución
            $id_institucion = $_SESSION['id_institucion'];
        

        } elseif ($_SESSION['rol'] == 7 || $_SESSION['rol'] == 8) {
            // Vinculador Estatal y Pres AEIDET: también usan su propia institución
            $id_institucion = $_SESSION['id_institucion'];



        } else {
            echo "<script>
                    alert('No tienes permisos para registrar usuarios.');
                    window.location.href = '../VISTA/registros/registro_usuarios.php';
                  </script>";
            exit();
        }
    }

    $usuarioModel = new UsuarioModel();

    // Validar duplicado por usuario o correo
    if ($usuarioModel->verificarDuplicado($usuario, $correo)) {
        echo "<script>
                alert('El usuario o correo ya está en uso. Por favor, elige otro.');
                window.location.href = '../VISTA/registros/registro_usuarios.php';
              </script>";
        exit();
    }

    // Insertar usuario con institución
    if ($usuarioModel->insertarUsuario(
        $nombre,
        $apellido_paterno,
        $apellido_materno,
        $usuario,
        $correo,
        $contrasenaEnrypt,
        $id_rol,
        $id_institucion
    )) {
        echo "<script>
                alert('Usuario registrado con éxito.');
                window.location.href = '../VISTA/registros/registro_admin_local.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Error al registrar el usuario. Verifica que la institución exista.');
                window.location.href = '../VISTA/registros/registro_admin_local.php';
              </script>";
        exit();
    }
} else {
    echo "<script>
            alert('Acceso denegado.');
            window.location.href = '../VISTA/registros/registro_admin_local.php';
          </script>";
    exit();
}
?>