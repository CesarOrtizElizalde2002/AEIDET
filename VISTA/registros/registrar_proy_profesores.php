<html>
<?php
include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_profesor.php');
?>

<head>
    <meta charset="UTF-8">
    <title>Registro De Proyectos</title>
    <link rel="stylesheet" href="../ESTILO/estilo_reg_proyectos.css"> 
</head>
<br>
<br>
<br>
<br>
<body>
    <form action="cet/MODELO/reg_proyectos_mod_profesor.php" method="POST">
        <h2>PROYECTOS DE EMPRENDIMIENTO</h2>
        <input type="text" name="nombre_proyecto" placeholder="NOMBRE DEL PROYECTO" required><br><br>
        
        <!-- Utiliza un select para la modalidad -->
        <select name="modalidad" required>
            <option value="">SELECCIONA UNA MODALIDAD</option>
            <option value="DIDACTICO">Didáctico</option>
            <option value="EMPRENDEDOR EN TECNOLOGIAS">Emprendedor en Tecnologías</option>
            <option value="EMPRENDEDOR SOCIAL">Emprendedor Social</option>
            <option value="EMPRENDEDOR VERDE">Emprendedor Verde</option>
            <option value="SOFTWARE">Software</option>
            <option value="TECNOLOGICO">Tecnológico</option>
        </select><br><br>
        
        <!-- Utiliza un select para la línea de investigación -->
        <select name="linea_investigacion" required>
            <option value="">SELECCIONA UNA LÍNEA DE INVESTIGACIÓN</option>
            <option value="DESARROLLO HUMANO SOCIAL Y EMOCIONAL">Desarrollo Humano Social y Emocional</option>
            <option value="DESARROLLO SUSTENTABLE Y MEDIO AMBIENTE">Desarrollo Sustentable y Medio Ambiente</option>
            <option value="DESARROLLO TECNOLOGICO">Desarrollo Tecnológico</option>
            <option value="INVESTIGACION EDUCATIVA">Investigación Educativa</option>
            <option value="INVESTIGACION DE CIENCIAS DE LA SALUD">Investigación de Ciencias de la Salud</option>
        </select><br>
        
        <!-- Campo de categoría oculto -->
        <input type="hidden" name="categoria" value="PROFESOR"><br>

        <input type="text" name="descripcion_proyecto" placeholder="DESCRIPCION DEL PROYECTO" required>
        
        </br>
        <input type="submit" value="REGISTRAR PROYECTO">
        </br>
        </br>
        </br>
        </br>
    </form>
</body>
</br>
</br>
</html>
