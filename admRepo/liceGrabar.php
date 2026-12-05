<?php
include("partir/conexion.php");

$nombre = ucwords(strtolower($_POST['nombre_lice']));
$carrrera_id = $_POST['carrrera_id'];

// Verificar si el nombre ya existe con la misma carrera_id
$verificar_query = "SELECT COUNT(*) as count FROM licenciados WHERE nombre_lice = '$nombre' AND carrrera_id = '$carrrera_id'";
$verificar_resultado = mysqli_query($con, $verificar_query);
$verificar_fila = mysqli_fetch_assoc($verificar_resultado);

if ($verificar_fila['count'] > 0) {
    // El nombre ya existe con la misma carrera_id, redireccionar a pagina_existe.php
    header("Location: liceLista.php?sw=1");
    exit;
}

// Si el nombre no existe con la misma carrera_id, realizar la inserción
$query = "INSERT INTO licenciados (nombre_lice, carrrera_id) VALUES ('$nombre', '$carrrera_id')";

mysqli_query($con, $query) or die("ERROR AL GUARDAR: " . mysqli_error($con));

header("Location: liceLista.php?sw=2");
?>
