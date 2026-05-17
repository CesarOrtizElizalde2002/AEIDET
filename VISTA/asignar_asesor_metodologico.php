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
require_once '../MODELO/conexion.php';

$id_proyecto = $_GET['id_proyecto'] ?? null;
if (!$id_proyecto) {
    echo "<p style='color:red;'>No se ha especificado un proyecto válido.</p>";
    exit();
}

// Tipo de asignación
$tipo_asignacion = 'METODOLOGICO';

// Obtener asesores con rol 2 que tengan menos de 3 proyectos del mismo tipo
// Obtener asesores con rol 2 que tengan menos de 3 proyectos del mismo tipo
$profesores_result = $conexion->query("
    SELECT u.id, u.nombre, u.apellido_paterno, u.apellido_materno, u.usuario,
           COUNT(pp.id_proyecto) as proyectos_asignados
    FROM usuarios u
    LEFT JOIN participante_proyectos pp 
        ON u.id = pp.id_usuario 
       AND pp.tipo_asignacion = '$tipo_asignacion'
       AND pp.estado = 'ACTIVO'
    WHERE u.id_rol = 2
      AND u.id_institucion = '".$_SESSION['id_institucion']."'
	GROUP BY u.id
    HAVING proyectos_asignados < 3
");


// Obtener asesor metodológico asignado (solo uno permitido por proyecto)
$check_asignado = $conexion->query("
    SELECT * FROM participante_proyectos  
    WHERE id_proyecto = $id_proyecto 
      AND tipo_asignacion='$tipo_asignacion'
      AND estado = 'ACTIVO'
");
$ya_asignado = $check_asignado->fetch_assoc();

// Manejar envío del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario = $_POST['id_usuario'] ?? null;
    if ($id_usuario) {

        // Verificar si ya está asignado a 3 proyectos activos
        $check_proyecto = $conexion->query("
            SELECT COUNT(*) as total 
            FROM participante_proyectos  
            WHERE id_usuario = $id_usuario 
              AND tipo_asignacion='$tipo_asignacion'
              AND estado = 'ACTIVO'
        ")->fetch_assoc();

        if ($check_proyecto['total'] >= 3) {
            echo "<script>
                    alert('Este asesor ya está asignado a 3 proyectos activos. No se puede agregar más.');
                    window.location.href='asignar_asesor_metodologico.php?id_proyecto=$id_proyecto';
                  </script>";
            exit();
        }

        if ($ya_asignado) {
            echo "<script>
                    alert('Ya existe un Asesor Metodológico asignado. Solo se permite uno.');
                    window.location.href='asignar_asesor_metodologico.php?id_proyecto=$id_proyecto';
                  </script>";
            exit();
        }

        // Asignar asesor (por defecto estado ACTIVO)
        $stmt = $conexion->prepare("INSERT INTO participante_proyectos (id_proyecto, id_usuario, tipo_asignacion, fecha, estado) VALUES (?, ?, ?, NOW(), 'ACTIVO')");
        $stmt->bind_param("iis", $id_proyecto, $id_usuario, $tipo_asignacion);
        $stmt->execute();
        $stmt->close();

        echo "<script>
                alert('Asesor Metodológico asignado correctamente.');
                window.location.href='asignar_asesor_metodologico.php?id_proyecto=$id_proyecto';
              </script>";
        exit();
    }
}
// Cargar asesor asignado (para mostrar en tabla)
$asesor_asignado = null;
if ($ya_asignado) {
    $id_asesor = $ya_asignado['id_usuario'];
    $res = $conexion->query("SELECT nombre, apellido_paterno, apellido_materno, usuario FROM usuarios WHERE id = $id_asesor");
    $asesor_asignado = $res->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Asesor Metodológico</title>
<link rel="stylesheet" href="../ESTILO/detalles_proyectos.css">
        <style>

/* Ajuste para que el contenido no se tape con el header fijo */
body {
    padding-top: 20px; 
    background-color: #f4f4f4; 
    font-family: Arial, sans-serif;
}

/* Títulos */
h2, h3 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}

/* Contenedor general */
.contenedor-proyecto {
    max-width: 600px;
    margin: auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

/* Formularios */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* Select y botón */
select, input[type="submit"] {
    padding: 12px;
    font-size: 1em;
    border-radius: 6px;
    border: 1px solid #ccc;
    width: 100%;
}

input[type="submit"] {
    background-color: #fd7e14;
    color: white;
    border: none;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

input[type="submit"]:hover {
    background-color: #e06a00;
}

/* Botón eliminar */
.btn-eliminar {
    display: inline-block;
    padding: 10px 20px;
    border-radius: 6px;
    background-color: #dc3545;
    color: white;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    margin-top: 15px;
}

.btn-eliminar:hover {
    transform: translateY(-2px);
    background-color: #b52b34;
}

    </style>
</head>
<body>
    <br><br><br><br>
    <h2>Asignación de Asesor Metodológico</h2>

    <div class="contenedor-proyecto">
        <?php if (!$ya_asignado): ?>
            <form method="post" class="formulario-proyecto">
                <select name="id_usuario" class="input-formulario" required>
                    <option value="">Selecciona un Asesor Metodológico</option>
                    <?php while ($profesor = $profesores_result->fetch_assoc()): ?>
                        <option value="<?= $profesor['id'] ?>">
                            <?= htmlspecialchars($profesor['nombre'] . ' ' . $profesor['apellido_paterno'] . ' ' . $profesor['apellido_materno']) ?>
                            (Proyectos: <?= $profesor['proyectos_asignados'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>

                <input type="submit" value="Asignar Asesor" class="btn-asignar">
            </form>
        <?php else: ?>
            <h3>Asesor Metodológico Asignado</h3>
            <p><strong>Nombre:</strong> <?= htmlspecialchars($asesor_asignado['nombre'] . ' ' . $asesor_asignado['apellido_paterno'] . ' ' . $asesor_asignado['apellido_materno']) ?></p>
            <p><strong>Correo:</strong> <?= htmlspecialchars($asesor_asignado['usuario']) ?></p>
            <a href="../VISTA/eliminar_asesor_proyecto.php?id_usuario=<?= $ya_asignado['id_usuario'] ?>&id_proyecto=<?= $id_proyecto ?>&tipo=METODOLOGICO"
               class="btn-eliminar"
               onclick="return confirm('¿Eliminar a este asesor del proyecto?');">REMOVER</a>
        <?php endif; ?>
    </div>
</body>
</html>