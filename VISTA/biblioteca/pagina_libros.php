<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ahora sí puedes leer el id_usuario
$id_usuario = $_SESSION['id_usuario'] ?? null;

if (!$id_usuario) {
    echo "Usuario no identificado.";
    exit;
}

// 🚫 Evitar que el navegador guarde la página en caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');
include_once("../encabezados/encabezado_pie_admin_local.php");
require_once('../../MODELO/libros_registrar.php');

// Verificar sesión
if (!$id_usuario) {
    echo "Usuario no identificado.";
    exit;
}

// Agregar libro
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirmar_agregar'])) {
    $titulo = $_POST['titulo'];
    $link_biblioteca = $_POST['link_biblioteca'];
    $descripcion = $_POST['descripcion'];
    $id_tipo_ayuda = 1;

    if (agregarLibro($conexion, $titulo, $link_biblioteca, $descripcion, $id_tipo_ayuda, $fecha_creacion, $id_usuario)) {
        header("Location: {$_SERVER['PHP_SELF']}");
        exit();
    } else {
        echo "Error al agregar el libro.";
    }
}

// Eliminar libro
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirmar_eliminar'])) {
    $id_biblioteca = $_POST['id_biblioteca'];
    if (eliminarLibro($conexion, $id_biblioteca)) {
        header("Location: {$_SERVER['PHP_SELF']}");
        exit();
    } else {
        echo "Error al eliminar el libro.";
    }
}
// Obtener libros
$libros = obtenerLibrosPorUsuarioYTipoAyuda($conexion, $id_usuario, 1);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libros</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_Libros.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
</head>
<br><br><br><br>
<body>
    <h1>Libros 📚</h1>

    <!-- Formulario de agregar -->
    <form name="formAgregarLibro" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" onsubmit="confirmarAgregar(event)">
        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="titulo" required>

        <label for="link_biblioteca">Link del libro:</label>
        <input type="text" id="link_biblioteca" name="link_biblioteca" required>

        <label for="descripcion">Descripción:</label>
        <textarea id="descripcion" name="descripcion" rows="4"></textarea>

        <input type="hidden" name="id_tipo_ayuda" value="1">
        <input type="hidden" name="confirmar_agregar" id="confirmar_agregar" value="">
        <input type="submit" value="Agregar" class="btn-agregar">
    </form>

    <!-- Botón para mostrar/ocultar -->
    <button class="toggle-btn" onclick="toggleLibros()">Mostrar / Ocultar libros registrados</button>
    <!-- Lista de libros -->
    <div id="librosList" class="libros-list">
                <!-- Buscador -->
    <input type="text" id="buscarLibro" placeholder="Buscar libro por título..." onkeyup="filtrarLibros()">

        <?php foreach ($libros as $libro): ?>
            <div class="libro">
                <div class="libro-info">
                    <h3><?php echo htmlspecialchars($libro['titulo']); ?></h3>
                    <p><?php echo htmlspecialchars($libro['descripcion']); ?></p>
                </div>
                <div class="libro-actions">
                    <a href="<?php echo htmlspecialchars($libro['link_biblioteca']); ?>" target="_blank" class="ver-btn">Ver PDF</a>
                    <a href="../VISTA/modificar_libro.php?id_biblioteca=<?php echo htmlspecialchars($libro['id_biblioteca']); ?>" class="btn-modificar">Modificar</a>
                    <form name="formEliminarLibro_<?php echo $libro['id_biblioteca']; ?>" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" onsubmit="return false;">
                        <input type="hidden" name="id_biblioteca" id="id_biblioteca_<?php echo $libro['id_biblioteca']; ?>" value="">
                        <input type="hidden" name="confirmar_eliminar" id="confirmar_eliminar_<?php echo $libro['id_biblioteca']; ?>" value="">
                        <input type="button" value="Eliminar" class="btn-eliminar" onclick="confirmarEliminar(event, <?php echo $libro['id_biblioteca']; ?>)">
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        function confirmarAgregar(event) {
            event.preventDefault();
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¿Deseas agregar este libro?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, agregar!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('confirmar_agregar').value = '1';
                    document.forms['formAgregarLibro'].submit();
                }
            });
        }

        function confirmarEliminar(event, id_biblioteca) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¿Deseas eliminar este libro?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('confirmar_eliminar_' + id_biblioteca).value = '1';
                    document.getElementById('id_biblioteca_' + id_biblioteca).value = id_biblioteca;
                    document.forms['formEliminarLibro_' + id_biblioteca].submit();
                }
            });
        }

        function filtrarLibros() {
            let input = document.getElementById('buscarLibro').value.toLowerCase();
            let libros = document.querySelectorAll('.libro');
            libros.forEach(libro => {
                let titulo = libro.querySelector('h3').innerText.toLowerCase();
                libro.style.display = titulo.includes(input) ? 'flex' : 'none';
            });
        }

        function toggleLibros() {
            let librosList = document.getElementById('librosList');
            librosList.style.display = librosList.style.display === 'none' ? 'flex' : 'none';
        }

        // Inicialmente ocultar la lista
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('librosList').style.display = 'none';
        });
    </script>
</body>
</html>

<?php $conexion->close(); ?>
