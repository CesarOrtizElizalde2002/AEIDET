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

$id_usuario = $_SESSION['id_usuario'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar'])) { 
    $titulo = $_POST['titulo']; 
    $link_biblioteca = $_POST['link_biblioteca']; 
    $descripcion = $_POST['descripcion']; 
    $fecha_hora = str_replace("T", " ", $_POST['fecha']); // Convierte datetime-local a formato MySQL DATETIME
    $id_tipo_ayuda = 5;
    $id_usuario = $_SESSION['id_usuario'];

    $stmt = $conexion->prepare("INSERT INTO biblioteca_ayuda
        (titulo, link_biblioteca, descripcion, id_tipo_ayuda, fecha_de_curso, id_usuario)
        VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssisi", $titulo, $link_biblioteca, $descripcion, $id_tipo_ayuda, $fecha_hora, $id_usuario);

    if ($stmt->execute()) {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "Error al agregar el curso: " . $stmt->error;
    }
    $stmt->close();
}


// ELIMINAR CURSO
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirmar_eliminacion'])) {
    $id_biblioteca = $_POST['id_biblioteca'];

    $stmt = $conexion->prepare("DELETE FROM biblioteca_ayuda WHERE id_biblioteca = ?");
    $stmt->bind_param("i", $id_biblioteca);

    if ($stmt->execute()) {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "Error al eliminar el curso: " . $conexion->error;
    }
    $stmt->close();
}

// OBTENER CURSOS DEL USUARIO
$cursos = $conexion->query("SELECT id_biblioteca, titulo, link_biblioteca, descripcion, fecha_de_curso 
                            FROM biblioteca_ayuda 
                            WHERE id_usuario = $id_usuario AND id_tipo_ayuda = 5");

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Cursos</title>
<link rel="stylesheet" href="../../ESTILO/estilo_Libros.css?v=<?php echo time(); ?>">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function toggleCursos() {
    let cursosList = document.getElementById("cursosList");
    cursosList.style.display = cursosList.style.display === "none" ? "flex" : "none";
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
            document.getElementById('deleteForm-' + id_biblioteca).submit();
        }
    })
}

function buscarCursos() {
    let input = document.getElementById("buscar");
    let filter = input.value.toLowerCase();
    let cursos = document.getElementById("cursosList").getElementsByClassName("libro");
    for (let i = 0; i < cursos.length; i++) {
        let titulo = cursos[i].getElementsByTagName("h3")[0].innerText;
        cursos[i].style.display = titulo.toLowerCase().includes(filter) ? "flex" : "none";
    }
}
</script>
</head>
<body>
<br><br><br><br>
<h1>Registrar Cursos 📝</h1>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data">
    <label for="titulo">Título:</label>
    <input type="text" id="titulo" name="titulo" required><br>

    <label for="link_biblioteca">Link del curso:</label>
    <input type="text" id="link_biblioteca" name="link_biblioteca" required><br>

    <label for="descripcion">Descripción:</label>
    <textarea id="descripcion" name="descripcion" rows="4"></textarea><br>

    <label for="fecha">Fecha:</label>
    <input type="datetime-local" id="fecha" name="fecha" required><br>

    <input type="submit" name="agregar" value="Agregar Curso" class="btn-agregar">
</form>
<br><br>

<button class="toggle-btn" onclick="toggleCursos()">Cursos registrados</button>

<div id="cursosList" class="libros-list" style="display:none;">
    <input type="text" id="buscar" onkeyup="buscarCursos()" placeholder="Buscar cursos por título...">
    <?php while ($row = $cursos->fetch_assoc()): ?>
        <div class="libro">
            <div class="libro-info">
                <h3><?php echo htmlspecialchars($row['titulo']); ?></h3>
                <p><?php echo htmlspecialchars($row['descripcion']); ?></p>
                <p>Fecha y hora: <?php echo htmlspecialchars($row['fecha_de_curso']); ?></p>
                <a href="<?php echo htmlspecialchars($row['link_biblioteca']); ?>" target="_blank" class="ver-btn">Ver Curso</a><br>
            </div>
            <div class="libro-actions">
                <a href="../VISTA/modificar_curso.php?id_biblioteca=<?php echo $row['id_biblioteca']; ?>" class="btn-modificar">Modificar</a>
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
