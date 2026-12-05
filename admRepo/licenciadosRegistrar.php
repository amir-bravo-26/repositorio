<?php
include("partir/conexion.php");
include("partir/check.php");
include("partir/arriba.php");





$consulta="SELECT * FROM carrrera";
$resultado=mysqli_query($con,$consulta);
?>



        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="text-success card-title">Formulario de Registro Licenciados</h1>
        </div>
    <form action="liceGrabar.php" method="POST"  enctype="multipart/form-data"> 
      <h5 class="text-primary card-title"><b>Apellidos y Nombres:</b></h5> 
        <input type="text" name="nombre_lice" required class="form-control" ><br>
        
           <select name="carrrera_id" id="carrrera_id" class="form-control" required>
            <option value="" disabled selected>Seleccione la Carrera:</option>
            <?php
            include("admRepo/partir/conexion.php");

            // Modifica la consulta para filtrar los cargos de estudiantes y egresados
            $cons = "SELECT * FROM carrrera ";
            $res = mysqli_query($con, $cons);

            while ($reg = mysqli_fetch_array($res)) {
                ?>                            
                <option value="<?php echo $reg['id']; ?>">
                    <?php echo $reg['nombre_carrera']; ?>
                </option>
                <?php
            }
            ?>                            
        </select><br>

        <button type = "sutmit" class="btn btn-success btn-block btn-rounded">REGISTRAR</button>
    </form>



<?php
include("partir/abajo.php");
?>
