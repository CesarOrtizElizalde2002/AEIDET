<?php
// Inicia la sesión antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_local.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuarios</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_registrar_usuarios.css"> <!-- Hoja de estilo externa -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- SweetAlert2 -->
	<style>
	body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 0;
}

/* Contenedor que centra el formulario */
.contenedor-formulario {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    min-height: calc(100vh - 120px); /* resta espacio para header y footer */
    padding-top: 50px;
    padding-bottom: 50px;
}

/* Formulario */
form {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    width: 450px;
    margin: auto;
}
.form-row {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}
.form-group {
    flex: 1;
}
span {
    font-size: 0.75em;
    color: #c0392b;
    margin-top: 4px;
}
.styled-button {
    display: block;
    margin: 25px auto 0 auto;
    padding: 12px 25px;
    background: linear-gradient(135deg, #007bff, #00c6ff);
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}
.styled-button:hover {
    transform: scale(1.05);
    background: linear-gradient(135deg, #0056b3, #0099cc);
}
	</style>
</head>
<body>
    <br><br><br>

    <h2>Crear una cuenta nueva</h2>

    <!-- Formulario de registro -->
    <form id="registroForm" method="POST" action="../../CONTROLADOR/registrar_usuarios.php">
        <div class="form-group">
            <label para="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>

        <div class="form-group">
            <label para="apellido_paterno">Apellido Paterno:</label>
            <input type="text" id="apellido_paterno" name="apellido_paterno" required>
        </div>

        <div class="form-group">
            <label para="apellido_materno">Apellido Materno:</label>
            <input type="text" required name="apellido_materno">
        </div>

        <!-- Correo -->
        <div class="form-group">
            <label for="correo">Correo:</label>
            <input type="email" id="correo" name="correo" required>
            <span>Si el correo se repite, no se guardará el usuario.</span>
        </div>

        <!-- Usuario -->
        <div class="form-group">
            <label for="usuario">Usuario:</label>
            <input type="text" id="usuario" name="usuario" required>
            <span>Debe ser único, no se guardará si ya existe.</span>
        </div>

        <div class="form-group">
            <label para="contraseña">Contraseña:</label>
            <input type="password" required name="contraseña" id="contraseña">
        </div>

        <div class="form-group">
            <label para="id_rol">Tipo de usuario:</label>
            <select required name="id_rol" id="id_rol">
                <option value="">Selecciona tipo de usuario</option>
                <option value="1">ADMINISTRADOR</option>
                <option value="2">PROFESOR</option>
                <option value="3">ALUMNO</option>
            </select>
        </div>

        <!-- Botón estilizado para registrar -->
        <input type="button" value="Registrar" onclick="confirmarRegistro()" class="styled-button">
    </form>

    <!-- SweetAlert2 para confirmar el registro -->
    <script>
        function confirmarRegistro() {
            Swal.fire({
                title: 'Registrar usuario',
                text: 'Por favor, verifica que toda la información es correcta antes de continuar.',
                icon: 'question',
                showCancelButton: true, /* Muestra el botón de cancelar */
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí',
                cancelButtonText: 'No',
                customClass: {
                    title: 'my-title', /* Estilo para el título */
                    content: 'my-content' /* Estilo para el contenido */
                }
            }).then((result) => {
                if (result.isConfirmed) { /* Si se confirma, envía el formulario */
                    document.getElementById("registroForm").submit();
                }
            });
        }
    </script>

    <br><br><br><br><br>
</body>
</html>