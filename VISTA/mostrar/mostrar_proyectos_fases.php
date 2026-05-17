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
        case 5: include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_vin_estatal.php'); break;
        case 6: include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_pres_AEIDET.php'); break;
        case 7: include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_vin_plt.php'); break;
        case 8: include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_pres_ALIDET.php'); break;
        default: include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_global.php'); break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Proyectos</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_listas.css">
</head>

<br><br><br><br>
<body>

<h1>📁 PROYECTOS POR INSTITUCIÓN</h1>

<!-- BUSCADOR -->
<div class="search-bar">
    <input type="text" id="searchInput" placeholder="Buscar nombre del proyecto...">
    <select id="searchInstitucion"><option value="">TODAS LAS INSTITUCIONES</option></select>
    <select id="searchFase">
        <option value="">TODAS LAS FASES</option>
        <option value="LOCAL">LOCAL</option>
        <option value="ESTATAL">ESTATAL</option>
        <option value="NACIONAL">NACIONAL</option>
        <option value="INTERNACIONAL">INTERNACIONAL</option>
    </select>
    <select id="searchCategoria">
        <option value="">TODAS LAS CATEGORÍAS</option>
        <option value="Alumno">Alumno</option>
        <option value="Profesor">Profesor</option>
    </select>
    <select id="searchTipo">
        <option value="">TODOS LOS TIPOS</option>
        <option value="Emprendimiento">Emprendimiento</option>
        <option value="Prototipo">Prototipo</option>
    </select>
</div>

<div id="contenedorProyectos"></div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const input = document.getElementById("searchInput");
    const selectFase = document.getElementById("searchFase");
    const selectInst = document.getElementById("searchInstitucion");
    const contenedor = document.getElementById("contenedorProyectos");

    function cargarProyectos() {
        const q = input.value;
        const fase = selectFase.value;
        const institucion = selectInst.value;
        const categoria = document.getElementById("searchCategoria").value;
        const tipo = document.getElementById("searchTipo").value;

        fetch("../../CONTROLADOR/mostrar_proyectos_global.php?"
            + "q=" + encodeURIComponent(q)
            + "&fase=" + encodeURIComponent(fase)
            + "&institucion=" + encodeURIComponent(institucion)
            + "&categoria=" + encodeURIComponent(categoria)
            + "&tipo=" + encodeURIComponent(tipo)
        )
        .then(res => res.json())
        .then(data => {
            contenedor.innerHTML = data.html;

            if (selectInst.options.length === 1) {
                data.instituciones.forEach(inst => {
                    const option = document.createElement("option");
                    option.value = inst.cct;
                    option.textContent = inst.acronimo;
                    selectInst.appendChild(option);
                });
            }

            document.querySelectorAll(".fase-contenedor").forEach(faseCont => {
                const contenido = faseCont.querySelector(".contenido-fase");
                const filas = contenido.querySelectorAll("tbody tr");
                contenido.style.display = filas.length > 0 ? "block" : "none";
            });
        });
    }

    input.addEventListener("keyup", cargarProyectos);
    selectFase.addEventListener("change", cargarProyectos);
    selectInst.addEventListener("change", cargarProyectos);
    document.getElementById("searchCategoria").addEventListener("change", cargarProyectos);
    document.getElementById("searchTipo").addEventListener("change", cargarProyectos);

    cargarProyectos();
});

// 🔥 Delegación para expandir/colapsar fases y convertir
document.addEventListener("click", function(e) {
    const btn = e.target.closest(".toggle-fase");
    if (btn) {
        const contenido = btn.nextElementSibling;
        const oculto = getComputedStyle(contenido).display === "none";
        contenido.style.display = oculto ? "block" : "none";
        btn.innerHTML = btn.textContent.replace(oculto ? "⮟" : "⮝", oculto ? "⮝" : "⮟").trim();
    }

    const btnConvertir = e.target.closest(".btn-convertir");
    if (btnConvertir) {
        const idProyecto = btnConvertir.dataset.id;
        const targetFase = btnConvertir.dataset.target;
        if (confirm("¿Seguro que deseas convertir este proyecto a " + targetFase + "?")) {
            fetch("../../CONTROLADOR/convertir_proyecto.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "id_proyecto=" + encodeURIComponent(idProyecto) + "&fase=" + encodeURIComponent(targetFase)
            })
            .then(res => res.json())
            .then(data => {
                alert(data.mensaje);
                location.reload();
            });
        }
    }
});
</script>

</body>
</html>
