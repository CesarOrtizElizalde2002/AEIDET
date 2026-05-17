<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <title>verificar</title>
    </head>
    
    <body>
    
	<?php

$usuario=$_POST['usuario'];
$contraseña=$_POST['contraseña'];
    $peticion_usuario = mysqli_query($conexion,"SELECT * FROM usuario WHERE usuario = '$usuario' AND contraseña = '$contraseña'");
	$fila_usuario = mysqli_fetch_array($peticion_usuario);
	$cantidad_peticion_usuario = mysqli_num_rows($peticion_usuario);
	
	if(isset($cantidad_peticion_usuario) && $cantidad_peticion_usuario < 0) {	
		$_SESSION['usuario'] = $email;
	} else { echo "email o contraseña incorrecta"; }
    ?>
    	
    </body>
</html>