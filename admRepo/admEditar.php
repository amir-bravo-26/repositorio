<?php
include("partir/check.php");
include("partir/conexion.php");
include("partir/arriba.php");

$id=$_GET['id'];
///////////// obtiene los administrativos ///////////////
$consulta="SELECT * FROM administrativos WHERE id=$id";
$resultado=mysqli_query($con, $consulta);
$adm=mysqli_fetch_array($resultado);

///////////// obtiene las cargos ///////////////
$consultaC="SELECT * FROM cargo";
$resultadoC=mysqli_query($con, $consultaC);

?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
<h1 class="text-danger card-title"><u>Formulario para Editar Administradores</u> </h1>
</div>
    <form action="productosupdate.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" class="form-control" value="<?=$adm['id']?>">
    <h5 class="text-danger card-title"><b>CARGO:</b></h5> 
    <select name="cargo_id" class="form-control">
            <?php while($categoria=mysqli_fetch_array($resultadoC)){ ?>
                <option value="<?=$categoria['id']?>"
                <?php if($categoria['id']==$adm['cargo_id']){ echo "selected";}?>
                ><?=$categoria['nombre']?></option>
            <?php } ?>
           </select>
           <br>
    <h5 class="text-danger card-title"><b>NOMBRE:</b></h5> 
    <input type="text" name="nombre"  class="form-control" value="<?=$adm['nombreCompleto']?>"><br>
    <h5 class="text-danger card-title"><b>CARNET:</b></h5> 
    <input type="text" name="carnet"  class="form-control" value="<?=$adm['carnet']?>"><br>
    <!-- <h5 class="text-danger card-title"><b>Cantidad:</b></h5> 
    <input type="text" name="cantidad"  class="form-control" value="<?=$producto['cantidad']?>"><br> -->
    <h5 class="text-danger card-title"><b>CORREO:</b></h5> 
    <div class="input-group mb-3">
    <input type="text" name="correo" class="form-control" value="<?=$adm['correo']?>"><br>
    
    </div>
    <!-- <br>
    <h5 class="text-danger card-title"><b>Seleccione foto de producto: </b></h5> 
    
  <input type="file" name="foto" class="form-control" ><br>
<br> -->
    <button type = "sutmit" class="btn btn-outline-warning btn-block btn-rounded">MODIFICAR</button>
</form>
<?php
include("partir/abajo.php");
?>
