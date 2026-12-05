<?php 
    $con=mysqli_connect("localhost","root","","repositorio");
    if ($con -> connect_errno) {
        echo"no conecta";
        exit;
    }
?>