<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    echo "Usuario no identificado.";
    exit;
}

include_once($_SERVER['DOCUMENT_ROOT'].'/cet/VISTA/encabezados/encabezado_pie_admin_local.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro De Proyectos</title>
    <link rel="stylesheet" href="../../ESTILO/estilo_reg_proyectoss.css"> 
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Framework gob.mx -->
    <link href="https://framework-gb.cdn.gob.mx/assets/styles/main.css" rel="stylesheet">
    <style>
        /* Layout general */
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
            background: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        /* Contenido principal */
        main {
            flex: 1; /* ocupa todo el espacio y empuja el footer */
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 20px;
        }

        /* Footer oficial gob.mx */
        footer {
            width: 100%;       /* ocupa todo el ancho */
            margin-top: auto;  /* se queda al fondo */
            display: block;
            clear: both;
        }
    </style>
</head>
<body>

<!-- CONTENIDO PRINCIPAL -->
<main>
    <form id="registroProyectosForm" action="../../CONTROLADOR/registrar_proyectos.php" method="POST">
        <h2>REGISTRAR PROYECTO</h2>

        <input type="text" name="nombre_proyecto" placeholder="NOMBRE DEL PROYECTO" required><br>

        <select name="categoria" required>
            <option value="">SELECCIONAR CATEGORÍA</option>
            <option value="ALUMNO">ALUMNO</option>
            <option value="PROFESOR">PROFESOR</option>
        </select><br>

        <select id="tipoProyecto" name="tipo_proyecto" required>
            <option value="">SELECCIONA TIPO DE PROYECTO</option>
            <option value="EMPRENDIMIENTO">Emprendimiento</option>
            <option value="PROTOTIPO">Prototipo</option>
        </select><br>

        <select id="modalidadProyecto" name="modalidad" required>
            <option value="">SELECCIONA MODALIDAD</option>
        </select><br>

        <select name="linea_investigacion" required>
            <option value="">SELECCIONA UNA LÍNEA DE INVESTIGACIÓN</option>
            <option value="DESARROLLO HUMANO SOCIAL Y EMOCIONAL">Desarrollo Humano Social y Emocional</option>
            <option value="DESARROLLO SUSTENTABLE Y MEDIO AMBIENTE">Desarrollo Sustentable y Medio Ambiente</option>
            <option value="DESARROLLO TECNOLOGICO">Desarrollo Tecnológico</option>
            <option value="INVESTIGACION EDUCATIVA">Investigación Educativa</option>
            <option value="INVESTIGACION DE CIENCIAS DE LA SALUD">Investigación de Ciencias de la Salud</option>
        </select><br>

        <input type="text" name="descripcion_proyecto" placeholder="DESCRIPCIÓN DEL PROYECTO" required><br>

        <input type="submit" value="Registrar Proyecto">
    </form>
</main>

<!-- PIE DE PÁGINA oficial gob.mx -->
<footer>
    <script src="https://framework-gb.cdn.gob.mx/gobmx.js"></script>
</footer>

<script>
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

    tipoSelect.addEventListener('change', () => {
        const tipo = tipoSelect.value;
        modalidadSelect.innerHTML = '<option value="">SELECCIONA MODALIDAD</option>';
        if (modalidades[tipo]) {
            modalidades[tipo].forEach(mod => {
                const opt = document.createElement('option');
                opt.value = mod;
                opt.textContent = mod;
                modalidadSelect.appendChild(opt);
            });
        }
    });

    document.getElementById('registroProyectosForm').addEventListener('submit', function(event) {
        event.preventDefault();
        Swal.fire({
            title: '¿Desea registrar el proyecto?',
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
