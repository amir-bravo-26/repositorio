<?php
include("partir/conexion.php");
include("partir/check.php");
include("partir/arriba.php");

$consulta="SELECT * FROM cargo";
$resultado=mysqli_query($con,$consulta);
?>



        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="text-success card-title">Formulario Para Crear Administradores</h1>
        </div>
        <a href="admLista.php" class=" btn  btn-rounded btn-outline-primary "> Lista Administrativos</a>
<br><br>

    <form action="admGrabar.php" method="POST"  enctype="multipart/form-data"> 
    <!-- //class="was-validated" //para verificar -->
    <!-- <h5 class="text-primary card-title"><b>CATEGORIA:</b></h5> 
        <select name="cargo_id" id="cargo_id" class="form-control">
            <?php while ($dato=mysqli_fetch_array($resultado)){ ?>
            <option value="<?=$dato['id']?>"><?=$dato['nombre']?></option>
            <?php }?>
        </select><br><br> -->
    <h5 class="text-primary card-title"><b>APELLIDO PATERNO:</b></h5> 
        <input type="text" name="paterno" required class="form-control" ><br>
        <h5 class="text-primary card-title"><b>APELLIDO MATERNO:</b></h5> 
        <input type="text" name="materno" class="form-control" ><br>
        <h5 class="text-primary card-title"><b>NOMBRE:</b></h5> 
        <input type="text" name="nombre" required class="form-control" ><br>
    <h5 class="text-primary card-title"><b>CARNET:</b></h5> 
        <input type="text" name="carnet" required class="form-control"><br>
    <h5 class="text-primary card-title"><b>CORREO:</b></h5> 
        <input type="text" name="correo" required class="form-control"><br>
        <select name="cargo_id" id="cargo_id" class="form-control" required>
            <option value="" disabled selected>Seleccione el cargo:</option>
            <?php
            include("admRepo/partir/conexion.php");

            // Modifica la consulta para filtrar los cargos de estudiantes y egresados
            $cons = "SELECT * FROM cargo WHERE nombre IN ( 'Directora','Secretario')";
            $res = mysqli_query($con, $cons);

            while ($reg = mysqli_fetch_array($res)) {
                ?>                            
                <option value="<?php echo $reg['id']; ?>">
                    <?php echo $reg['nombre']; ?>
                </option>
                <?php
            }
            ?>                            
        </select><br>
    <!-- <h5 class="text-primary card-title"><b>PRECIO UNITARIO:</b></h5> 
    <div class="input-group mb-3">
    <input type="text" style="text-align: right" name="pu"  class="form-control" >
    <div class="input-group-prepend">
      <span class="input-group-text">Bs.</span>
    </div>
    </div> 
    <h5 class="text-primary card-title"><b>FOTO DEL PRODUCTO:</b></h5>
         <input type="file" name="foto" class="form-control"><br>-->
        <button type = "sutmit" class="btn btn-success btn-block btn-rounded">REGISTRAR</button>
    </form>



<?php
include("partir/abajo.php");
?>



           <!--
    < class="was-validated"
        
    input type="text" class="form-control" id="uname" placeholder="Enter username" name="uname" required>
    <div class="valid-feedback">Valid.</div>
    <div class="invalid-feedback">Please fill out this field.</div>-->