<?php
// Inicia la sesión antes de cualquier salida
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
        case 7: // Pres AEIDET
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

// Conexión a base de datos
require_once('../../MODELO/conexion.php');

// ✅ Si el usuario es SUPERADMIN, obtener lista de instituciones
$instituciones = [];
if ($_SESSION['rol'] == 4) {
    $sql = "SELECT cct, nombre_Insti FROM instituciones";
    $res = $conexion->query($sql);
    while ($row = $res->fetch_assoc()) {
        $instituciones[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuarios</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_registrar_usuarios.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<style>
	h2{
		color:#d4c19c;
	}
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
input[type="text"],
input[type="email"],
input[type="password"],
select {
    width: 100%;
    height: 40px;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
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
<br><br><br>
<body>
    <main class="contenedor-formulario">
        <form id="registroForm" method="POST" action="../../CONTROLADOR/registrar_usuarios.php">
            <h2>Registrar Usuario</h2>
            <!-- Tipo de usuario -->
            <div class="form-group" style="text-align:center;">
                <label for="id_rol">Tipo de usuario:</label><br>
                <select id="id_rol" name="id_rol" required>
                    <option value="">Selecciona tipo</option>
                    <option value="1">ADMIN LOCAL</option>
                    <option value="4">SUPERADMIN</option>
                    <option value="5">VINCULADOR ESTATAL</option>
                    <option value="6">PRESIDENTE AEIDET</option>
                    <option value="7">VINCULADOR DE INSTITUCION</option>
                    <option value="8">PRESIDENTE ALIDET</option>
                </select>
            </div>
            <!-- Nombre y apellidos en una sola fila -->
            <div class="form-row">
                <div class="form-group">
                    <label for="apellido_paterno">Apellido Paterno:</label>
                    <input type="text" id="apellido_paterno" name="apellido_paterno" required>
                </div>
                <div class="form-group">
                    <label for="apellido_materno">Apellido Materno:</label>
                    <input type="text" id="apellido_materno" name="apellido_materno" required>
                </div>
				<div class="form-group">
                    <label for="nombre">Nombre o Nombres:</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>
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

            <!-- Contraseña -->
            <div class="form-group">
                <label for="contraseña">Contraseña:</label>
                <input type="password" id="contraseña" name="contraseña" required>
            </div>

            

            <!-- Institución (solo visible para SUPERADMIN) -->
            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 4): ?>
			<div class="form-group" style="text-align:center;">
				<label for="id_institucion">Institución:</label><br>
				<select id="id_institucion" name="id_institucion" required>
					<option value="">Selecciona institución</option>
					<?php foreach ($instituciones as $inst): ?>
						<option value="<?= $inst['cct'] ?>"><?= htmlspecialchars($inst['nombre_Insti']) ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<?php endif; ?>

            <!-- Botón centrado -->
            <input type="button" value="Registrar" onclick="confirmarRegistro()" class="styled-button">
        </form>
    </main>

    <script>
        function confirmarRegistro() {
            Swal.fire({
                title: 'Registrar usuario',
                text: 'Verifica que toda la información es correcta antes de continuar.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("registroForm").submit();
                }
            });
        }
    </script>
</body>
</html>