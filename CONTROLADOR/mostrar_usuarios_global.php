<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/mostrar_usuarios_global.php');
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/eliminar_usuarios_global.php');

// ✅ Iniciar sesión solo si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$q   = isset($_GET['q']) ? $_GET['q'] : "";
$rol = isset($_GET['rol']) ? $_GET['rol'] : "";

$usuarios = obtenerUsuariosConRol1($q, $rol);

if (count($usuarios) > 0) {
    foreach ($usuarios as $usuario) {
        echo "<tr>
            <td>{$usuario['nombre']}</td>
            <td>{$usuario['apellido_paterno']}</td>
            <td>{$usuario['apellido_materno']}</td>
            <td>{$usuario['usuario']}</td>
            <td>{$usuario['correo']}</td>
            <td>{$usuario['rol']}</td>
            <td>{$usuario['institucion']}</td>
            <td>{$usuario['fecha_creacion']}</td>
            <td>";

        // ✅ Reglas de eliminación:
        // - No mostrar botón eliminar si el usuario listado es rol 4 (Superadmin)
        // - No mostrar botón eliminar si el usuario listado es rol 5 o 6 (Vinculador Estatal / Pres AEIDET)
        if ($usuario['rol'] != 4 && $usuario['rol'] != 5 && $usuario['rol'] != 6 && $usuario['rol'] != 7 && $usuario['rol'] != 8) {
            echo "<a href='../../MODELO/eliminar_usuarios_global.php?id={$usuario['id']}' 
                     class='btn btn-danger' 
                     onclick='return confirm(\"¿Eliminar?\");'>ELIMINAR</a>";
        } else {
            echo "<span class='btn btn-secondary disabled' 
                       title='Este usuario no puede ser eliminado'>Protegido</span>";
        }

        echo " <a href='../../VISTA/modificar/modificar_usuarios.php?id={$usuario['id']}' 
                 class='btn btn-warning'>MODIFICAR</a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='9'>No se encontraron usuarios</td></tr>";
}
?>