<?php
include("partir/conexion.php");


$nombreM=$_POST['nombreM'];


$consulta="INSERT INTO modalidad SET

nombreM='$nombreM';
";
//ejecutar la consulta
mysqli_query($con,$consulta) or die("ERROR AL GUARDAR: " .mysqli_error($con));
header("Location: modalidadListar.php?menu=4");

?>


