<?php
include("partir/check.php");
include("partir/arriba.php");
?>
    <h1> REGISTRAR </h1>
    <form action="cargoGrabar.php" method="post">
    <h3 class="text-primary card-title"><b>CARGO:</b></h3> 
        <input class="form-control" type="text" name="nombre" id="nombre"><br>
        <input class="btn btn-success btn-block btn-rounded" type="submit" value="registrar cargo">
    </form>

    <a href="cargoLista.php" class="btn btn-sm btn-rounded btn-outline-info">Lista Cargo Administrativo</a> <br>
    <?php
include("partir/abajo.php");
?>