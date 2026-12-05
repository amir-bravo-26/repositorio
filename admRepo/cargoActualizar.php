<?php
include ("partir/conexion.php");

$id=$_POST['id'];
$nombre=$_POST['nombre'];

$consulta="UPDATE cargo SET 
nombre='$nombre'
WHERE id = $id;
";

$resultado=mysqli_query($con,$consulta);
if($resultado){
    header("Location: cargoLista.php");
}
else{
    echo "ERROR EN LA CONSULTA".mysqli_error($con);    
}

?>


