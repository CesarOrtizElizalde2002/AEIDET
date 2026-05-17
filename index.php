<?php
include_once("VISTA/encabezados/encabezado_pie_login.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LOGIN DE ACCESO AL SISTEMA</title>
    <link rel="stylesheet" href="ESTILO/ne_login.css">
    <!-- FontAwesome para íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<header>
    <!-- Tu navbar ya viene de encabezado_pie_login.php -->
</header>

<div class="main-container">
    <!-- Columna izquierda: formulario -->
    <main class="login-wrapper">
        <div class="login-card">
            <h2>Iniciar sesión</h2>
            <form action="MODELO/validar.php" method="POST">
                <input type="text" placeholder="Usuario" name="usuario" required>
                <input type="password" placeholder="Contraseña" name="contrasena" required>
                <input type="submit" value="Ingresar" name="btningresar" class="btn-primary">
            </form>
        </div>
    </main>

    <!-- Columna derecha: imagen -->
    <aside class="image-wrapper">
        <img src="IMAGENES/3.jpg" alt="Imagen institucional">
    </aside>
</div>

<!-- Pie de página oficial ya incluido en encabezado_pie_login.php -->

<!-- Manejo del error de credenciales -->
<script>
<?php if (isset($_GET['error']) && $_GET['error'] === 'credenciales'): ?>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'Usuario o contraseña incorrectos.',
        confirmButtonText: 'Aceptar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = window.location.href.split("?")[0];
        }
    });
<?php endif; ?>
</script>

</body>
</html>