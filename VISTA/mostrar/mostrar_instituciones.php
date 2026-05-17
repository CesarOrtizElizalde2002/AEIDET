<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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
        case 7: // Pres ALIDET
            include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_vin_plt.php');
            break;
        case 8: // Pres ALIDET
            include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_pres_ALIDET.php');
            break;


        default: // Todos los demás roles (admin global, locales, etc.)
            include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_global.php');
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Instituciones Registradas</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_mostrar_usuarios.css">
</head>

<br><br><br><br><br>

<body>

<h1>INSTITUCIONES REGISTRADAS</h1>

<!-- Buscador -->
<div class="search-bar">
    <input type="text" id="searchInput" placeholder="Buscar por nombre o acrónimo...">
    <select id="searchEstado">
        <option value="">TODAS</option>
        <option value="activa">ACTIVAS</option>
        <option value="inactiva">INACTIVAS</option>
    </select>
</div>

<!-- Tabla -->
<table>
    <thead>
        <tr>
            <th>CCT</th>
            <th>Acrónimo</th>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody id="institucionesBody">
        <!-- Llenado vía AJAX -->
    </tbody>
</table>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const input = document.getElementById("searchInput");
    const select = document.getElementById("searchEstado");
    const tbody = document.getElementById("institucionesBody");

    function cargarInstituciones() {
        const q = input.value;
        const estado = select.value;

        fetch("../../CONTROLADOR/mostrar_instituciones.php?q=" 
                + encodeURIComponent(q) 
                + "&estado=" 
                + encodeURIComponent(estado))
            .then(res => res.text())
            .then(html => {
                tbody.innerHTML = html;
            });
    }

    input.addEventListener("keyup", cargarInstituciones);
    select.addEventListener("change", cargarInstituciones);

    cargarInstituciones(); // Carga inicial
});
</script>

</body>
</html>
