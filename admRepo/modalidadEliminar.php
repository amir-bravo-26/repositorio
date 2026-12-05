<?php
// include("partir/check.php");
include("partir/connect.php");
$id=$_GET['id'];

$consulta="DELETE FROM modalidad WHERE id=$id";
//ejecutar la consulta
mysqli_query($con,$consulta)or die("ERROR AL GUARDAR: " .mysqli_error($con));
header("Location:modalidadListar.php?menu=1");
?>



