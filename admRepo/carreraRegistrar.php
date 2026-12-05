<?php
include("partir/conexion.php");
include("partir/check.php");
include("partir/arriba.php");
?>


        <!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="text-danger card-title">&nbsp &nbsp &nbsp &nbsp <u>Formulario para Crear Nuevas Carreras</u></h1>
</div>



    <form action="carreraGrabar.php" method="POST" class="was-validated"> 
    <h5 class="text-danger card-title"><b>CARRERA:</b></h5> 
        <input type="text" name="nombre_carrera" required class="form-control" ><br>

        <button type = "sutmit" class="btn btn-outline-warning btn-block btn-rounded">REGISTRAR</button>
    </form>


<?php
include("partir/abajo.php");
?>
