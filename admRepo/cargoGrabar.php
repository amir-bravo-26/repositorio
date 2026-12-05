<?php 
    include("partir/conexion.php");
    $nombre=$_POST['nombre'];

    $query="INSERT cargo (nombre) 
    VALUES ('$nombre')";

    mysqli_query($con,$query) or die("ERROR AL GUARDAR: " .mysqli_error($con));
    header("Location: cargoLista.php?");
?>