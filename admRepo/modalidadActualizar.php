<?php
// include("partir/check.php");
include("partir/conexion.php");
$id=$_POST['id'];
$nombreM=$_POST['nombreM'];

$consulta="UPDATE modalidad SET
nombreM='$nombreM'
WHERE id=$id;
";

//ejecutar la consulta
mysqli_query($con,$consulta);
header("Location: modalidadListar.php?menu=1");
?>



