<?php
include("partir/conexion.php");
include("partir/check.php");
include("partir/arriba.php");
?>


        <!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="text-danger card-title">&nbsp &nbsp &nbsp &nbsp <u>Formulario Para Crear Nuevas modalidades</u></h1>
</div>


    <form action="modalidadGrabar.php" method="POST" class="was-validated"> 
    <h5 class="text-danger card-title"><b>modalidad:</b></h5> 
        <input type="text" name="nombreM" required class="form-control" ><br>
       


        <button type = "sutmit" class="btn btn-outline-warning btn-block btn-rounded">REGISTRAR</button>
    </form>

   
<?php
include("partir/abajo.php");
?>



           <!--
    < class="was-validated"
        
    input type="text" class="form-control" id="uname" placeholder="Enter username" name="uname" required>
    <div class="valid-feedback">Valid.</div>
    <div class="invalid-feedback">Please fill out this field.</div>-->