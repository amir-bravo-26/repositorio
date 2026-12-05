<?php
include("partir/check.php");
include("partir/conexion.php");
$id=$_GET['id'];

$consulta="DELETE FROM administrativos WHERE id=$id";
//ejecutar la consulta
mysqli_query($con,$consulta)or die("ERROR AL GUARDAR: " .mysqli_error($con));
header("Location: admLista.php?menu=3");
?>



