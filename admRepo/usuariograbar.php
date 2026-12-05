<?php
include("partir/conexion.php");

$usuario = $_POST['usuario'];
$contraseña = $_POST['contraseña'];
$correo = $_POST['correo'];
$carnet = $_POST['carnet'];

// Insertar los valores en la tabla de usuarios
$insertQuery = "INSERT INTO usuarios (usuario, contraseña, correo, carnet) 
VALUES ('$usuario', '$contraseña', '$correo', '$carnet')";
mysqli_query($con, $insertQuery);


?>
