<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/MODELO/conexion.php');
?>

<form id="filtrosForm">
    <div class="form-group">
        <label>Fase:</label>
        <select name="fase" class="form-control">
            <option value="todas">Todas</option>
            <option value="local">Local</option>
            <option value="estatal">Estatal</option>
            <option value="nacional">Nacional</option>
            <option value="internacional">Internacional</option>
        </select>
    </div>

    <div class="form-group">
        <label>Institución:</label>
        <select name="institucion" class="form-control">
            <option value="todas">Todas</option>
            <?php
            $res = $conexion->query("SELECT cct, nombre_Insti FROM instituciones");
            while($row = $res->fetch_assoc()){
                echo "<option value='{$row['cct']}'>{$row['nombre_Insti']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label>Modalidad:</label>
        <select name="modalidad" class="form-control">
            <option value="todas">Todas</option>
            <?php
            $res = $conexion->query("SELECT DISTINCT modalidad FROM proyectos");
            while($row = $res->fetch_assoc()){
                echo "<option value='{$row['modalidad']}'>{$row['modalidad']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label>Tipo de proyecto:</label>
        <select name="tipo_proyecto" class="form-control">
            <option value="todas">Todos</option>
            <?php
            $res = $conexion->query("SELECT DISTINCT tipo_proyecto FROM proyectos");
            while($row = $res->fetch_assoc()){
                echo "<option value='{$row['tipo_proyecto']}'>{$row['tipo_proyecto']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label>Línea de investigación:</label>
        <select name="linea_investigacion" class="form-control">
            <option value="todas">Todas</option>
            <?php
            $res = $conexion->query("SELECT DISTINCT linea_investigacion FROM proyectos");
            while($row = $res->fetch_assoc()){
                echo "<option value='{$row['linea_investigacion']}'>{$row['linea_investigacion']}</option>";
            }
            ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Generar PDF</button>
</form>

<script>
document.getElementById('filtrosForm').addEventListener('submit', function(e){
    e.preventDefault();
    const formData = new FormData(this);

    fetch('/cet/pdf/pdf_personalizado.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.blob())
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        window.open(url, '_blank'); // abre el PDF en nueva pestaña
    });
});
</script>
