<?php
        // Inicia la sesión antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
		include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');
		include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_local.php');
	   

if (isset($_GET['id_proyecto'])) {
    $id_proyecto = $_GET['id_proyecto'];

    $stmt = $conexion->prepare("SELECT id_proyecto, nombre_proyecto, descripcion_proyecto, fase, modalidad, categoria, tipo_proyecto, linea_investigacion 
                                FROM proyectos 
                                WHERE id_proyecto = ?");
    $stmt->bind_param("i", $id_proyecto);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($proyecto = $result->fetch_assoc()) {
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Proyecto</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_reg_proyectoss.css"> 
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body><br><br><br>
    <h2>EDITAR PROYECTO</h2>
    <form id="editarProyectoForm" action="../../MODELO/modificar_proyectos.php" method="POST">
        <input type="hidden" name="id_proyecto" value="<?php echo $proyecto['id_proyecto']; ?>">
		
		<label for="fase">Fase del Proyecto:</label>
        <select id="fase" name="fase" required>
            <option value="local" <?php if ($proyecto['fase']=="LOCAL") echo "selected"; ?>>LOCAL</option>
            <option value="estatal" <?php if ($proyecto['fase']=="ESTATAL") echo "selected"; ?>>ESTATAL</option>
			<option value="nacional" <?php if ($proyecto['fase']=="NACIONAL") echo "selected"; ?>>NACIONAL</option>
            <option value="internacional" <?php if ($proyecto['fase']=="INTERNACIONAL") echo "selected"; ?>>INTERNACIONAL</option>
        </select><br>
		
        <label for="nombre_proyecto">Nombre del Proyecto:</label>
        <input type="text" name="nombre_proyecto" value="<?php echo $proyecto['nombre_proyecto']; ?>" required><br>

        <!-- Categoría -->
        <label for="categoria">Categoría:</label>
        <select name="categoria" required>
            <option value="ALUMNO" <?php if ($proyecto['categoria']=="ALUMNO") echo "selected"; ?>>ALUMNO</option>
            <option value="PROFESOR" <?php if ($proyecto['categoria']=="PROFESOR") echo "selected"; ?>>PROFESOR</option>
        </select><br>

        <!-- Tipo de proyecto -->
        <label for="tipo_proyecto">Tipo de Proyecto:</label>
        <select id="tipoProyecto" name="tipo_proyecto" required>
            <option value="EMPRENDIMIENTO" <?php if ($proyecto['tipo_proyecto']=="EMPRENDIMIENTO") echo "selected"; ?>>EMPRENDIMIENTO</option>
            <option value="PROTOTIPO" <?php if ($proyecto['tipo_proyecto']=="PROTOTIPO") echo "selected"; ?>>PROTOTIPO</option>
        </select><br>

        <!-- Modalidad dinámica -->
        <label for="modalidad">Modalidad:</label>
        <select id="modalidadProyecto" name="modalidad" required>
            <option value="">SELECCIONA MODALIDAD</option>
        </select><br>

        <!-- Línea de investigación -->
        <label for="linea_investigacion">Línea de Investigación:</label>
        <select name="linea_investigacion" required>
            <option value="DESARROLLO HUMANO SOCIAL Y EMOCIONAL" <?php if ($proyecto['linea_investigacion']=="DESARROLLO HUMANO SOCIAL Y EMOCIONAL") echo "selected"; ?>>Desarrollo Humano Social y Emocional</option>
            <option value="DESARROLLO SUSTENTABLE Y MEDIO AMBIENTE" <?php if ($proyecto['linea_investigacion']=="DESARROLLO SUSTENTABLE Y MEDIO AMBIENTE") echo "selected"; ?>>Desarrollo Sustentable y Medio Ambiente</option>
            <option value="DESARROLLO TECNOLOGICO" <?php if ($proyecto['linea_investigacion']=="DESARROLLO TECNOLOGICO") echo "selected"; ?>>Desarrollo Tecnológico</option>
            <option value="INVESTIGACION EDUCATIVA" <?php if ($proyecto['linea_investigacion']=="INVESTIGACION EDUCATIVA") echo "selected"; ?>>Investigación Educativa</option>
            <option value="INVESTIGACION DE CIENCIAS DE LA SALUD" <?php if ($proyecto['linea_investigacion']=="INVESTIGACION DE CIENCIAS DE LA SALUD") echo "selected"; ?>>Investigación de Ciencias de la Salud</option>
        </select><br>

        <label for="descripcion_proyecto">Descripción:</label>
        <input type="text" name="descripcion_proyecto" value="<?php echo $proyecto['descripcion_proyecto']; ?>" required><br>

        <input type="submit" value="Actualizar Proyecto">
    </form>

    <script>
        // Modalidades según tipo
        const modalidades = {
            "EMPRENDIMIENTO": [
                "EMPRENDEDOR EN TECNOLOGIAS",
                "EMPRENDEDOR SOCIAL",
                "EMPRENDEDOR VERDE"
            ],
            "PROTOTIPO": [
                "PROTOTIPO DIDACTICO",
                "PROTOTIPO DE DESARROLLO DE SOFTWARE",
                "PROTOTIPO TECNOLOGICO"
            ]
        };

        const tipoSelect = document.getElementById('tipoProyecto');
        const modalidadSelect = document.getElementById('modalidadProyecto');

        // Cargar modalidades al entrar
        function cargarModalidades(tipo, seleccionada="") {
            modalidadSelect.innerHTML = '<option value="">SELECCIONA MODALIDAD</option>';
            if (modalidades[tipo]) {
                modalidades[tipo].forEach(mod => {
                    const opt = document.createElement('option');
                    opt.value = mod;
                    opt.textContent = mod;
                    if (mod === seleccionada) opt.selected = true;
                    modalidadSelect.appendChild(opt);
                });
            }
        }

        // Inicializar con valores del proyecto
        cargarModalidades("<?php echo $proyecto['tipo_proyecto']; ?>", "<?php echo $proyecto['modalidad']; ?>");

        // Actualizar cuando cambie tipo
        tipoSelect.addEventListener('change', () => {
            cargarModalidades(tipoSelect.value);
        });

        // Confirmación con SweetAlert
        document.getElementById('editarProyectoForm').addEventListener('submit', function(event) {
            event.preventDefault();
            Swal.fire({
                title: '¿Desea actualizar el proyecto?',
                showCancelButton: true,
                confirmButtonText: 'Sí',
                cancelButtonText: 'No',
                width: '30%',
                icon: 'question'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    </script>
</body>
</html>
<?php
    } else {
        echo "Proyecto no encontrado.";
    }
    $stmt->close();
    $conexion->close();
} else {
    echo "ID no proporcionado.";
}
?>
