<?php
include("partir/check.php");
include("partir/arriba.php");
$consulta = "SELECT * FROM archivosinsta";
$resultado = mysqli_query($con, $consulta);
?>


<?php 
if (isset($_GET['sw'])) {
  # code...
  $sw=$_GET['sw'];
} else {
  $sw=0;
}

?>

<?php
                      if($sw==2){
                          echo '<div class="alert alert-danger">
                          El Numero de Carnet Ya Esta Registrado!
                      </div>';
                      }
                      if($sw==2000){
                          echo '<div class="alert alert-warning">
                          ERROR EN EL CARNET  VERIFICAR POR FAVOR!
                      </div>';
                      }

                      if($sw==1){
                        echo '<div class="alert alert-success">CREACION EXITOSA</div>'.
                        '<div class="alert alert-success">
                        </div>';
                    } if($sw==4000){
                      echo '<div class="alert alert-warning">
                      ERROR CORREO YA EXISTE, VERIFICAR POR FAVOR!
                      <p>La habilitación para acceder al sistema estará disponible en aproximadamente 48 horas a partir de la fecha.</p>
                  </div>';
                  }if($sw==5000){
                    echo '<div class="alert alert-warning">
                    El correo no contiene "@incoslapaz.org", VERIFIQUE POR FAVOR!
                </div>';
                }
                if($sw==6000){
                  echo '<div class="alert alert-danger">
                  VERIFIQUE EL CAPCHA POR FAVOR!
              </div>';
              }
                

                  
                  //   if($menu==100){
                  //     echo '<div class="alert alert-success">
                  //     <center> Usuario Registrado </center>
                  // </div>';
                  // }
                  ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="text-success card-title">Formulario de Registro de Proyecto para Años Anteriores a 2022</h1>
</div>
<?php if ($usuarioC['cargo_id'] == "Secretario" || $usuarioC['cargo_id'] == "Directora") { ?>
    <form action="proyec2022Grabar.php" method="POST" enctype="multipart/form-data">
      
        <h5 class="text-primary card-title"><b>Titulo:</b></h5>
        <input type="text" name="titulo" required class="form-control" placeholder="Ingrese el titulo del proyecto"><br>
        <div class="form-group">
        <h5 class="text-primary card-title"><b>Descripcion - Resumen / No mas de 200 palabras:</b></h5> 
        <textarea class="form-control" name="descripcion" rows="12" placeholder="Ingrese la descripción del proyecto" required></textarea>
                </div>
        <h5 class="text-primary card-title"><b>Autor:</b></h5>
        <input type="text" name="autor" id="autor" class="form-control" ><br>

           
<!-- Elegir la carrera para ver los tutores en esa carrera con filtración -->
<select name="carrrera_id" id="carrrera_id" class="form-control" required>
    <option value="" disabled selected>Ingrese la Carrera:</option>
    <?php
    include("admRepo/partir/conexion.php");
    $cons = "select * from carrrera";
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

<select name="licenciados_id" id="licenciados_id" class="form-control" required>
    <option value="" disabled selected>Seleccione el Tutor:</option>
    <?php
    include("admRepo/partir/conexion.php");
    $cons = "select * from licenciados";
    $res = mysqli_query($con, $cons);
    while ($reg = mysqli_fetch_array($res)) {
    ?>            
      <option value="<?php echo $reg['id']; ?>" data-carrera-id="<?php echo $reg['carrrera_id']; ?>">
        <?php echo $reg['nombre_lice']; ?>
      </option>
    <?php
    }
    ?>                            
</select><br>

        <fieldset>
        <!-- <h5 class="text-primary card-title"><b>ingrese la carrera:</b></h5> -->
        <select name="modalidad_id" id="modalidad_id" class="form-control" required>
        <option value="" disabled selected>Ingrese la Modalidad:</option>
        <?php
            include("admRepo/partir/conexion.php");
            $cons = "select * from modalidad";
            $res = mysqli_query($con, $cons);
            while ($reg = mysqli_fetch_array($res)) {
            ?>
            
            <option value="<?php echo $reg['id']; ?>">
            <?php echo $reg['nombreM']; ?>
                </option>
            <?php
            }
            ?>                            
        </select>
        <!-- <input type="text" name="carrera_id" id="carrera_id" placeholder="ingrese la carrera" required=""> -->
        </fieldset>
    <br>

    <h5 class="text-primary card-title"><b>Gestion:</b></h5> 
        <input type="text" name="gestion" required class="form-control"><br>
        
          
        <h5 class="text-primary card-title"><b>Agregar Proyecto:</b></h5>
        <input type="file" name="pdf[]" class="form-control" accept="application/pdf" multiple><br>

       
        <?php date_default_timezone_set('America/La_Paz');?>      
        <h5 class="text-primary card-title"><b>Fecha publicacion:</b></h5> 
        <input class="form-control" type="text" name="fecha_publicacion" id="fecha_publicacion"  value="<?php echo date('d-m-Y'); ?>" placeholder="Fecha actual" readonly required><br>

       

        <button type="submit" class="btn btn-success btn-block btn-rounded">REGISTRAR</button>
    </form>
<?php } else { ?>

    <div class="alert alert-danger">Usted no puede editar.</div>
<?php } ?>
<?php
include("partir/abajo.php");
?>

<!-- Script para filtrar tutores según la carrera seleccionada -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
$(document).ready(function(){
    // Al cambiar la selección de la carrera
    $('#carrrera_id').change(function(){
        var selectedCarrera = $(this).val();
        
        // Ocultar todos los tutores
        $('#licenciados_id option').hide();
        
        // Mostrar solo los tutores de la carrera seleccionada
        $('#licenciados_id option[data-carrera-id="' + selectedCarrera + '"]').show();
        
        // Restaurar el valor predeterminado en la selección de tutores
        $('#licenciados_id').val('').prop('disabled', false);
    });
});
</script>