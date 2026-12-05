<?php
include("partir/check.php");
include("partir/conexion.php");
$id=$_GET['id'];
$consulta="DELETE FROM carrrera WHERE id=$id";
//ejecutar la consulta
mysqli_query($con,$consulta)or die("ERROR AL GUARDAR: " .mysqli_error($conn));
header("Location: categorialistar.php?menu=4");

?>