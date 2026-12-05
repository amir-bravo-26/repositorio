<?php
include("partir/check.php");
include("partir/conexion.php");
include("partir/arriba.php");

$id=$_GET['id'];
///////////// obtiene los administrativos ///////////////
$consulta="SELECT * FROM licenciados WHERE id=$id";
$resultado=mysqli_query($con, $consulta);
$adm=mysqli_fetch_array($resultado);

///////////// obtiene las cargos ///////////////
$consultaC="SELECT * FROM carrrera";
$resultadoC=mysqli_query($con, $consultaC);

?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
<h1 class="text-danger card-title"><u>Formulario para Editar Administradores</u> </h1>
</div>
    <form action="liceUpdate.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" class="form-control" value="<?=$adm['id']?>">
    <h5 class="text-danger card-title"><b>CARGO:</b></h5> 
    <select name="carrrera_id" class="form-control">
            <?php while($categoria=mysqli_fetch_array($resultadoC)){ ?>
                <option value="<?=$categoria['id']?>"
                <?php if($categoria['id']==$adm['carrrera_id']){ echo "selected";}?>
                ><?=$categoria['nombre_carrera']?></option>
            <?php } ?>
           </select>
           <br>
    <h5 class="text-danger card-title"><b>NOMBRE:</b></h5> 
    <input type="text" name="nombre_lice"  class="form-control" value="<?=$adm['nombre_lice']?>"><br>
  

    <button type = "sutmit" class="btn btn-outline-warning btn-block btn-rounded">MODIFICAR</button>
</form>
<?php
include("partir/abajo.php");
?>
