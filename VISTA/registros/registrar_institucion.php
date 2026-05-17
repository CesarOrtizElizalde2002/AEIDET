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
        case 8: // Pres AEIDET
            include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_pres_ALIDET.php');
            break;

        default: // Todos los demás roles (incluye superadmin y admin global)
            include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_global.php');
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Institución</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_registrar_usuarios.css">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
		h2{
			color:#d4c19c;
		}
        .form-row {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        .form-group {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
		.styled-button {
    display: block;
    margin: 25px auto 0 auto;
    padding: 12px 25px;
    background: linear-gradient(135deg, #9f2241, #611232);
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}
.styled-button:hover {
    transform: scale(1.05);
    background: linear-gradient(135deg, #611232, #9f2241);
}
    </style>
</head>
<body>
    <main class="contenedor-formulario">
        <form id="institucionForm" method="POST" action="../../CONTROLADOR/registrar_institucion.php">
            <h2>Registrar Institución</h2>

            <div class="form-group">
    <label for="nombre_Insti">Nombre completo:</label>
    <input 
        type="text" 
        id="nombre_Insti" 
        name="nombre_Insti" 
        placeholder="Ej. Centro de Estudios Tecnológicos 123"
        required
    >
</div>

<div class="form-group">
    <label for="cct">CCT:</label>
    <input 
        type="text" 
        id="cct" 
        name="cct" 
        placeholder="Ej. 15ETC0012H"
        required
    >
</div>

<!-- Acrónimo y Teléfono en una sola fila -->
<div class="form-row">
    <div class="form-group">
        <label for="acronimo">Acrónimo:</label>
        <input 
            type="text" 
            id="acronimo" 
            name="acronimo" 
            placeholder="Ej. CET 123"
            required
        >
    </div>

    <div class="form-group">
        <label for="telefono">Teléfono:</label>
        <input 
            type="text" 
            id="telefono" 
            name="telefono"
            placeholder="Ej. 55 1234 5678"
        >
    </div>
</div>

<div class="form-group">
    <label for="direccion">Dirección:</label>
    <input 
        type="text" 
        id="direccion" 
        name="direccion" 
        placeholder="Ej. Av. Principal #45, Col. Centro"
        required
    >
</div>

            <input type="button" value="Registrar" onclick="confirmarRegistro()" class="styled-button">
        </form>
    </main>
<?php if (isset($_GET['error']) && $_GET['error'] == 'vacios'): ?>
<script>
Swal.fire({
    icon: 'warning',
    title: 'Campos incompletos',
    text: 'Debes completar todos los campos obligatorios antes de continuar.',
    confirmButtonColor: '#9f2241'
});
</script>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] == 'cct'): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'CCT duplicado',
    text: 'El CCT ingresado ya está registrado.',
    confirmButtonColor: '#9f2241'
});
</script>
<?php endif; ?>

<?php if (isset($_GET['ok']) && $_GET['ok'] == 1): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Institución registrada',
    text: 'La institución se guardó correctamente.',
    confirmButtonColor: '#28a745'
});
</script>
<?php endif; ?>


    <script>
        function confirmarRegistro() {
            Swal.fire({
                title: 'Registrar institución',
                text: '¿Deseas guardar esta institución?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("institucionForm").submit();
                }
            });
        }
    </script>
</body>
</html>