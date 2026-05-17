<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once("../MODELO/conexion.php");

// 🔹 Filtros desde GET
$q                = isset($_GET['q']) ? mysqli_real_escape_string($conexion, $_GET['q']) : "";
$fase             = isset($_GET['fase']) ? mysqli_real_escape_string($conexion, $_GET['fase']) : "";
$institucionFiltro= isset($_GET['institucion']) ? mysqli_real_escape_string($conexion, $_GET['institucion']) : "";
$categoriaFiltro  = isset($_GET['categoria']) ? mysqli_real_escape_string($conexion, $_GET['categoria']) : "";
$tipoProyectoFiltro = isset($_GET['tipo']) ? mysqli_real_escape_string($conexion, $_GET['tipo']) : "";

// 🔹 Obtener instituciones para el filtro
$instQuery = mysqli_query($conexion, "SELECT cct, acronimo FROM instituciones ORDER BY acronimo ASC");
$instituciones = [];
while ($i = mysqli_fetch_assoc($instQuery)) {
    $instituciones[] = $i;
}

// 🔹 Fases globales
$fases = ["LOCAL", "ESTATAL", "NACIONAL", "INTERNACIONAL"];
$html = "";

foreach ($fases as $tipoFase) {
    if ($fase !== "" && $fase !== $tipoFase) continue;

    // Construir condiciones dinámicas
    $condiciones = "p.nombre_proyecto LIKE '%$q%' AND p.fase = '$tipoFase'";
    if ($institucionFiltro !== "") $condiciones .= " AND p.id_institucion = '$institucionFiltro'";
    if ($categoriaFiltro !== "") $condiciones .= " AND p.categoria = '$categoriaFiltro'";
    if ($tipoProyectoFiltro !== "") $condiciones .= " AND p.tipo_proyecto = '$tipoProyectoFiltro'";

    $proyectosQuery = mysqli_query($conexion, "
        SELECT p.id_proyecto, p.nombre_proyecto, p.fecha_proyecto, p.fase, p.tipo_proyecto, p.categoria,
               i.nombre_Insti, i.acronimo
        FROM proyectos p
        INNER JOIN instituciones i ON p.id_institucion = i.cct
        WHERE $condiciones
        ORDER BY p.fecha_proyecto DESC
    ");

    if (mysqli_num_rows($proyectosQuery) === 0) continue;

    $html .= "
        <div class='fase-contenedor'>
            <button class='toggle-fase'>$tipoFase ⮟</button>
            <div class='contenido-fase' data-fase='$tipoFase' style='display:none;'>
                <table class='tabla-proyectos'>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Institución</th>
                            <th>Tipo</th>
                            <th>Categoría</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
    ";

    while ($p = mysqli_fetch_assoc($proyectosQuery)) {
        $html .= "
            <tr>
                <td>{$p['nombre_proyecto']}</td>
                <td>{$p['acronimo']}</td>
                <td>{$p['tipo_proyecto']}</td>
                <td>{$p['categoria']}</td>
                <td>{$p['fecha_proyecto']}</td>
                <td>
                    <a class='btn-ver' href='../mostrar/mostrar_proyectos.php?id_proyecto={$p['id_proyecto']}'>Ver</a>
        ";

        // 🔥 Botón Convertir a Nacional (solo Pres AEIDET y fase ESTATAL)
        if ($_SESSION['rol'] == 6 && strtoupper($p['fase']) == 'ESTATAL') {
            $html .= "
                    <button class='btn-ver btn-convertir' data-id='{$p['id_proyecto']}' data-target='NACIONAL'>
                        Convertir a Nacional
                    </button>
            ";
        }

        // 🔥 Botón Convertir a Estatal (solo Pres ALIDET y fase LOCAL)
        if ($_SESSION['rol'] == 8 && strtoupper($p['fase']) == 'LOCAL') {
            $html .= "
                    <button class='btn-ver btn-convertir' data-id='{$p['id_proyecto']}' data-target='ESTATAL'>
                        Convertir a Estatal
                    </button>
            ";
        }

        $html .= "
                </td>
            </tr>
        ";
    }

    $html .= "
                    </tbody>
                </table>
            </div>
        </div><br>
    ";
}

// 🔹 Respuesta JSON
$response = [
    "html" => $html,
    "instituciones" => $instituciones
];

header("Content-Type: application/json");
echo json_encode($response);
