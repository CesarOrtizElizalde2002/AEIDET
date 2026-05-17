<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');

function borrarUsuarioPorId($conexion, $id) {
    // Obtener rol del usuario a eliminar
    $sql = "SELECT id_rol FROM usuarios WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();

    if ($row) {
        $rolEliminar = intval($row['id_rol']);

        // Bloquear eliminación de roles protegidos y global
        if (in_array($rolEliminar, [1,4,5,6,7,8])) {
            echo "<script>
                    alert('No está permitido eliminar este tipo de usuario.');
                    window.location.href = '../VISTA/mostrar/mostrar_usuarios_global.php';
                  </script>";
            return;
        }
    }

    // ✅ Validar si el usuario tiene proyectos asociados
    $stmtCheck = $conexion->prepare("SELECT COUNT(*) as total FROM participante_proyectos WHERE id_usuario = ?");
    $stmtCheck->bind_param("i", $id);
    $stmtCheck->execute();
    $resCheck = $stmtCheck->get_result()->fetch_assoc();
    $stmtCheck->close();

    if ($resCheck['total'] > 0) {
        echo "<script>
                alert('No se puede eliminar este usuario porque tiene proyectos asociados.');
                window.location.href = '../VISTA/mostrar/mostrar_usuarios_global.php';
              </script>";
        return;
    }

    // Proceder con la eliminación si pasa las validaciones
    $stmtDel = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmtDel->bind_param("i", $id);
    $stmtDel->execute();

    if ($stmtDel->affected_rows > 0) {
        echo "<script>
                alert('Usuario eliminado correctamente.');
                window.location.href = '../VISTA/mostrar/mostrar_usuarios_global.php';
              </script>";
    } else {
        echo "<script>
                alert('No se pudo eliminar el usuario.');
                window.location.href = '../VISTA/mostrar/mostrar_usuarios_global.php';
              </script>";
    }

    $stmtDel->close();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    borrarUsuarioPorId($conexion, $id);
} else {
    echo "<script>
            alert('ID de usuario inválido.');
            window.location.href = '../VISTA/mostrar/mostrar_usuarios_global.php';
          </script>";
}
?>