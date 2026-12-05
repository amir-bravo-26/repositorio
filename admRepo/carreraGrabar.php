<?php
include("partir/conexion.php");

$nombre_carrera=$_POST['nombre_carrera'];


$consulta="INSERT INTO carrrera SET
nombre_carrera='$nombre_carrera';
";
//ejecutar la consulta
mysqli_query($con,$consulta) or die("ERROR AL GUARDAR: " .mysqli_error($con));
header("Location: carreraListar.php?menu=4");
?>