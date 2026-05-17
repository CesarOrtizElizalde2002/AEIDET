<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Evitar caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// Verificar sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit;
}

// Incluir encabezado según el rol
if (isset($_SESSION['rol'])) {
    switch ($_SESSION['rol']) {
        case 5: // Vinculador Estatal
            include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_vin_estatal.php');
            break;

        case 6: // Pres AEIDET
            include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_pres_AEIDET.php');
            break;
        case 7: // Vinculador Estatal
            include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_vin_plt.php');
            break;
        case 8: // Pres ALIDET
            include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_pres_ALIDET.php');
            break;

        default: // Todos los demás roles
            include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_global.php');
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrador de alumnos</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_mostrar_usuarios.css">
</head>
<br><br><br><br><br>
<body>
    <h1>USUARIOS EN EL SISTEMA</h1>

    <!-- Buscador dinámico -->
    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Buscar por nombre, apellido o correo...">
        <select id="searchRol">
            <option value="">TODOS</option>
            <option value="ADMINISTRADOR">ADMINS LOCAL</option>
            <option value="SUPER_USUARIO">SUPER ADMINS</option>
            <option value="PROFESOR">PROFESORES</option>
            <option value="ALUMNO">ALUMNOS</option>
        </select>
    </div>

    <!-- Tabla -->
    <table>
        <thead>
            <tr>
			<!-- El superAdmin sin instituciones no aparecera reflejado 
			en la lista, a menos de que se cree una institucion ficticia para la academia -->
                <th>Nombre</th>
                <th>Apellido Paterno</th>
                <th>Apellido Materno</th>
                <th>Usuario</th>
                <th>Correo</th>
                <th>Rol</th>
				<th>Institucion</th>
                <th>Fecha de Creación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody id="usuariosBody">
            <!-- Aquí se llenan dinámicamente las filas -->
        </tbody>
    </table>

    <!-- Script AJAX -->
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const input = document.getElementById("searchInput");
        const select = document.getElementById("searchRol");
        const tbody = document.getElementById("usuariosBody");

        function cargarUsuarios() {
            const q = input.value;
            const rol = select.value;

            fetch("../../CONTROLADOR/mostrar_usuarios_global.php?q=" + encodeURIComponent(q) + "&rol=" + encodeURIComponent(rol))
                .then(res => res.text())
                .then(html => {
                    tbody.innerHTML = html; // el controlador devuelve filas <tr>...</tr>
                });
        }

        // Filtrar mientras escribes
        input.addEventListener("keyup", cargarUsuarios);
        select.addEventListener("change", cargarUsuarios);

        // Cargar al inicio
        cargarUsuarios();
    });
    </script>
</body>
</html>