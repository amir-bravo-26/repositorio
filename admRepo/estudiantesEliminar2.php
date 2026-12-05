<?php
include ("partir/conexion.php");
$id=$_GET['cod'];
/*CAMBIAR QUE SEA UN UPDATE DE ESTADO
$consulta = "UPDATE cliente set estado = 'Inactivo' WHERE id_cliente='$cod'";
*/ 
$consulta = "DELETE FROM estudiantes WHERE id = $id";

$resultado=mysqli_query($con,$consulta);

if($resultado){
    header("Location: usuarios.php");
}
else{
    echo "ERROR EN LA CONSULTA".mysqli_error($con);    
}

?>