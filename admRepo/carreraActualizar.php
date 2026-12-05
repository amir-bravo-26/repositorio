<?php
include("partir/check.php");
include("partir/conexion.php");
$id=$_POST['id'];
$nombre_carrera=$_POST['nombre_carrera'];

$consulta="UPDATE carrrera SET
nombre_carrera='$nombre_carrera'
WHERE id=$id;
";

//ejecutar la consulta
mysqli_query($con,$consulta);
header("Location: carreraListar.php?menu=4");
?>