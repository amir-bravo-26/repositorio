<?php
include ("partir/conexion.php");
$id=$_GET['id'];
/*CAMBIAR QUE SEA UN UPDATE DE ESTADO
$consulta = "UPDATE cliente set estado = 'Inactivo' WHERE id_cliente='$cod'";
*/ 
$consulta = "UPDATE estudiantes set estado = '0' WHERE id='$id'";

$resultado=mysqli_query($con,$consulta);

if($resultado){
    header("Location: estudiantesListaActivos.php");
}
else{
    echo "ERROR EN LA CONSULTA".mysqli_error($con);    
}

?>