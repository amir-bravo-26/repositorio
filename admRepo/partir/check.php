<?php
session_start();

include("conexion.php");
// Comprobación de sesión
$usuario = $_SESSION['usuario'];
$contraseña = $_SESSION['contraseña'];

$consulta = "SELECT * FROM usuario WHERE usuario='$usuario'";
$resultado = mysqli_query($con, $consulta);
$filas = mysqli_num_rows($resultado);

if ($filas == 0) {
    header("Location: index.php?sw=2");
    exit;
}

$usuarioC = mysqli_fetch_array($resultado);

// Obtener el hash de la contraseña almacenada en la base de datos
$contraseña_hash = $usuarioC['contraseña'];

// Verificar la contraseña utilizando password_verify
if (!password_verify($contraseña, $contraseña_hash)) {
    header("Location: index.php?sw=2");
    exit;
}

// Resto del código para obtener el nombre del cargo
$cargo_id = $usuarioC['cargo_id'];

$query = "SELECT nombre FROM cargo WHERE id = $cargo_id";
$resultado = mysqli_query($con, $query);
$fila = mysqli_fetch_assoc($resultado);

$cargoNombre = $fila['nombre'];

$usuarioC['cargo_id'] = $cargoNombre;

$usuario_id = $usuarioC['id']; // Cambiar a usuario_id si es el campo correcto en tu tabla

$query2 = "SELECT titulo FROM archivosinsta WHERE titulo = titulo";
$resultado2 = mysqli_query($con, $query2);
$fila2 = mysqli_fetch_assoc($resultado2);

$archivoNombre = $fila2['titulo']; // Asignar el título desde la tabla "archivosinsta" a $archivoNombre

$usuarioC['titulo'] = $archivoNombre;
?>
