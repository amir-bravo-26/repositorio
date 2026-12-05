<?php

include("conexion.php");

// Comprobación de sesión
$usuario = $_SESSION['usuario'];

$consulta = "SELECT * FROM usuario WHERE usuario='$usuario'";
$resultado = mysqli_query($con, $consulta);
$filas = mysqli_num_rows($resultado);


$usuarioC = mysqli_fetch_array($resultado);
$usuario = $usuarioC['usuario']; // Asignar el valor del campo 'usuario' a la variable $usuario

// Ahora puedes usar $usuario en tu aplicación para hacer referencia al nombre de usuario del usuario autenticado.
?>

