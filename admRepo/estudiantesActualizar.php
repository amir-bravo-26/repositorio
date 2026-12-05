<?php
include ("partir/conexion.php");

$id=$_POST['id'];
$nombreAp=$_POST['nombreAp'];
$carnet=$_POST['carnet'];

$consulta="UPDATE estudiantes SET 
nombreAp='$nombreAp',
carnet='$carnet'
WHERE id = $id;
";

$resultado=mysqli_query($con,$consulta);
if($resultado){
    header("Location: estudiantesListaActivos.php");
}
else{
    echo "ERROR EN LA CONSULTA".mysqli_error($con);    
}

?>


