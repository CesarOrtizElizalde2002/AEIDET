     <?php
	 // Inicia sesión al inicio
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🚫 Evitar que el navegador guarde la página en caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// ✅ Verificar que el admin haya iniciado sesión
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
            <title>Usuarios administradores</title>
            <link rel="stylesheet" href="../../ESTILO/estilo_mostrar_usuarios.css">
        </head>
         <br><br><br><br><br>
<body>
    <h1>ADMINISTRADORES EN EL SISTEMA</h1>

<br><br>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellido Paterno</th>
                <th>Apellido Materno</th>
                <th>Usuario</th>
                <th>Correo</th>
                <th>Fecha de Creación</th>
                 <th>Acciones</th> <!-- Columna adicional para los botones -->
            </tr>
        </thead>
        <tbody>
            <?php
            include '../../CONTROLADOR/mostrar_administradores.php'; 
            $usuarios = obtenerUsuariosConRol1();
            if (count($usuarios) > 0) {
    foreach ($usuarios as $usuario) {
        echo "<tr>
            <td>".$usuario['nombre']."</td>
            <td>".$usuario['apellido_paterno']."</td>
            <td>".$usuario['apellido_materno']."</td>
            <td>".$usuario['usuario']."</td>
            <td>".$usuario['correo']."</td>
            <td>".$usuario['fecha_creacion']."</td>
            <td><a href='../../CONTROLADOR/mostrar_administradores.php?id=".$usuario['id']."' class='btn btn-danger' onclick='return confirm(\"¿Estás seguro de que deseas eliminar este usuario?\");'>ELIMINAR</a>
            <a href='../modificar/modificar_usuarios.php?id=".$usuario['id']."' class='btn btn-danger' >MODIFICAR</a>
            </td> 
          </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No se encontraron usuarios Administradores</td></tr>";
}
            ?>
        </tbody>
    </table>
</body>
 <br>
  <br>
   <br>
    <br>
     <br>
</html>