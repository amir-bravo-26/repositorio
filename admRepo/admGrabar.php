<?php
include("partir/conexion.php");
$paterno = ucwords(strtolower($_POST['paterno']));
$materno = ucwords(strtolower($_POST['materno']));
$nombre = ucwords(strtolower($_POST['nombre']));
$carnet = $_POST['carnet'];
$correo = $_POST['correo'];
$cargo_id = $_POST['cargo_id'];

$nombreCompleto = $paterno . ' ' . $materno . ' ' . $nombre;

// Generar un hash de contraseña utilizando Bcrypt
$contraseña = password_hash($carnet, PASSWORD_DEFAULT);

// Obtener la primera palabra del nombre antes del espacio
$primerPalabraNombre = strtok($nombre, " ");

// Concatenar la primera letra del apellido paterno y la primera palabra del nombre
$usuario = strtoupper(substr($paterno, 0, 1) . $primerPalabraNombre);

$query = "INSERT administrativos (nombreCompleto, carnet, correo, estado, cargo_id) VALUES 
('$nombreCompleto', '$carnet', '$correo', '1', '$cargo_id')";

mysqli_query($con, $query) or die("ERROR AL GUARDAR: " . mysqli_error($con));

// Insertar en la tabla usuarios
$queryUsuarios = "INSERT INTO usuario (nombre, usuario, contraseña, cargo_id, estado) 
VALUES ('$nombreCompleto', '$usuario', '$contraseña', '$cargo_id', '1')";

mysqli_query($con, $queryUsuarios) or die("ERROR AL GUARDAR EN USUARIOS: " . mysqli_error($con));

header("Location: admLista.php?menu=4");
?>



