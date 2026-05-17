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

// Verificar autenticación
if (!isset($_SESSION['id_usuario'])) {
    echo "Usuario no identificado.";
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

// Agregar video
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar'])) {
    $titulo = $_POST['titulo'];
    $link_biblioteca = $_POST['link_biblioteca'];
    $descripcion = $_POST['descripcion'];
    $id_tipo_ayuda = 2;

    $stmt = $conexion->prepare("INSERT INTO biblioteca_ayuda (titulo, link_biblioteca, descripcion, id_tipo_ayuda, fecha_creacion, id_usuario) VALUES (?, ?, ?, ?, NOW(), ?)");
    $stmt->bind_param("sssii", $titulo, $link_biblioteca, $descripcion, $id_tipo_ayuda, $id_usuario);

    if ($stmt->execute()) {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "Error al agregar el registro.";
    }
    $stmt->close();
}

// Eliminar video
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirmar_eliminacion'])) {
    $id_biblioteca = $_POST['id_biblioteca'];

    $stmt = $conexion->prepare("DELETE FROM biblioteca_ayuda WHERE id_biblioteca = ?");
    $stmt->bind_param("i", $id_biblioteca);

    if ($stmt->execute()) {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "Error al eliminar el registro.";
    }
    $stmt->close();
}

// Obtener videos del usuario
$videos = $conexion->query("SELECT id_biblioteca, titulo, link_biblioteca, descripcion FROM biblioteca_ayuda WHERE id_usuario = $id_usuario AND id_tipo_ayuda = 2");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>VIDEOS</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_Libros.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        #buscar {
            width: 100%;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
        }
    </style>
    <script>
        function toggleVideos() {
            var videosList = document.getElementById("videosList");
            videosList.style.display = videosList.style.display === "none" ? "flex" : "none";
        }

        function confirmDelete(id_biblioteca) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminarlo!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    var form = document.getElementById('deleteForm-' + id_biblioteca);
                    if(form) form.submit();
                }
            });
        }

        function buscarVideos() {
            var input = document.getElementById("buscar");
            var filter = input.value.toLowerCase();
            var videos = document.getElementById("videosList").getElementsByClassName("libro");
            for (var i = 0; i < videos.length; i++) {
                var titulo = videos[i].getElementsByTagName("h3")[0].innerText;
                videos[i].style.display = titulo.toLowerCase().includes(filter) ? "flex" : "none";
            }
        }
    </script>
</head>
<body>
    <br><br><br><br>
    <h1>Registrar Videos 🔊</h1>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post"> 
        <label for="titulo">Título:</label>
        <input type="text" id="titulo" name="titulo" required><br>

        <label for="link_biblioteca">Link del video:</label>
        <input type="text" id="link_biblioteca" name="link_biblioteca" required><br>

        <label for="descripcion">Descripción:</label>
        <textarea id="descripcion" name="descripcion" rows="4" cols="50"></textarea><br>

        <input type="hidden" name="id_tipo_ayuda" value="2">
        <input type="submit" name="agregar" value="Agregar" class="btn-agregar">
    </form>
    <br><br>

    <button class="toggle-btn" onclick="toggleVideos()">Videos registrados en el sistema</button>

    <div id="videosList" class="libros-list" style="display: none;">
        <input type="text" id="buscar" onkeyup="buscarVideos()" placeholder="Buscar videos por título...">
        <?php while ($row = $videos->fetch_assoc()): ?>
            <div class='libro'>
                <div class="libro-info">
                    <h3><?php echo htmlspecialchars($row['titulo']); ?></h3>
                    <p><?php echo htmlspecialchars($row['descripcion']); ?></p>
                    <a href='<?php echo htmlspecialchars($row['link_biblioteca']); ?>' target='_blank' class='ver-btn'>Ver Video</a>
                </div>
                <div class="libro-actions">
                    <a href="../VISTA/modificar_video.php?id_biblioteca=<?php echo htmlspecialchars($row['id_biblioteca']); ?>" class="btn-modificar">Modificar</a>
                    <form id="deleteForm-<?php echo $row['id_biblioteca']; ?>" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" onsubmit="return false;">
                        <input type="hidden" name="id_biblioteca" value="<?php echo $row['id_biblioteca']; ?>">
                        <input type="hidden" name="confirmar_eliminacion" value="1">
                        <input type="button" value="Eliminar" class="btn-eliminar" onclick="confirmDelete(<?php echo $row['id_biblioteca']; ?>)">
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

</body>
</html>

<?php
$conexion->close();
ob_end_flush();
?>
