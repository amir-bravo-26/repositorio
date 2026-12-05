<?php
include("partir/check.php");
include("partir/arriba.php");

// Obtener el nombre de usuari del usuari actual
$nombreUsuario = $usuarioC['nombre'];

// Consulta para obtener el id y el titulo de la tabla archivosinsta donde el nombr de estudiante es igual al nombr de usuari
$consultaArchivosInsta = "SELECT id, titulo FROM archivosinsta WHERE estudiante = '$nombreUsuario'";
$resultadoArchivosInsta = mysqli_query($con, $consultaArchivosInsta);

?>
<!-- Resto de tu código HTML -->

<?php if ($usuarioC['cargo_id'] == "Egresado" || $usuarioC['cargo_id'] == "Estudiante"|| $usuarioC['cargo_id'] == "Directora") { ?>

    <style>
  /* Estilo adicional para ajustar los videos uno al lado del otro */
  .video-container {
    display: flex;
    flex-wrap: wrap;
    gap: 10px; /* Espacio entre los videos */
  }

  .image-tile {
    flex: 0 0 calc(50% - 10px); /* Ajusta el ancho según tus necesidades, teniendo en cuenta el espacio entre ellos */
    box-sizing: border-box;
    overflow: hidden; /* Evitar que la imagen se extienda más allá del contenedor */
    position: relative; /* Para posicionar el botón de reproducción */
  }

  .image-tile video {
    width: 80%;
    height: auto;
  }

  .demo-gallery-poster {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
  }
</style>

<div class="row">  
  <div class="col-lg-12">
    <div class="card px-3"> 
      <div class="card-body">
        <div id="video-gallery" class="lightGallery video-container">
          <div class="image-tile">
            <h3>PREDEFENSA</h3>
            <a href="videos/vista.mp4">
              <video controls>
                <source src="videos/vista.mp4" type="video/mp4">
                Tu navegador no soporta el elemento de video.
              </video>
            </a>
          </div>
          <div class="image-tile">
            <h3>DEFENSA</h3>
            <a href="videos/vista.mp4">
              <video controls>
                <source src="videos/vista.mp4" type="video/mp4">
                Tu navegador no soporta el elemento de video.
              </video>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div><br>
<H1>FORMULARIO DE REGISTRO</H1>

    <!-- Mostrar el id y el titulo del archivo insta si se encontraron resultados en la consulta -->
    <?php
    if ($resultadoArchivosInsta && mysqli_num_rows($resultadoArchivosInsta) > 0) {
        $fila = mysqli_fetch_assoc($resultadoArchivosInsta);
        $idArchivoInsta = $fila['id'];
        $tituloArchivoInsta = $fila['titulo'];
        
    } else {
        echo "No se encontraron archivos insta para el estudiante con nombr de usuari: ";
    }
    ?>

<form action="proyectoGrabar.php" method="POST" enctype="multipart/form-data" class="was-validated">
        <h5 class="text-primary card-title"><b>TITULO:</b></h5>
        <input type="" name="titulo" required   class="form-control" readonly placeholder="Ingrese la titulo de su proyecto" value="<?= $tituloArchivoInsta ?>" ><br>

        <input type="number" name="archivosinsta_id" id="archivosinsta_id" required  class="form-control" readonly placeholder="" value="<?= $idArchivoInsta ?>" hidden  ><br>


       

                <h5 class="text-primary card-title"><b>AUTOR DEL PROYECTO:</b></h5>
                <input type="" name="estudiante" required   class="form-control" readonly placeholder="Estudiante" value="<?= $usuarioC['nombre'] ?>" ><br>

                <input hidden type="text"  name="estudiantes_id" id="estudiantes_id" class="form-control" value="<?= $usuarioC['estudiantes_id'] ?>"><br>

   
<!-- Elegir la carrera para ver los tutores en esa carrera con filtración -->
<select name="carrrera_id" id="carrrera_id" class="form-control" required>
    <option value="" disabled selected>SELECCIONE LA CARRERA:</option>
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
    <option value="" disabled selected>SELECCIONE EL TUTOR:</option>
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
        <select name="modalidad_id" id="modalidad_id" class="form-control" required>
        <option value="" disabled selected>SELECCIONE LA MODALIDAD:</option>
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
               </fieldset>
    <br>


        <fieldset>

        <select name="proyectoes_id" id="proyectoes_id" class="form-control" required>
        <option value="" disabled selected > SELECCIONE EL TIPO DE PROYECTO:</option>
        <?php
            include("admRepo/partir/conexion.php");
            $cons = "SELECT * FROM tipo_proyecto";
            $res = mysqli_query($con, $cons);
            while ($reg = mysqli_fetch_array($res)) {
            ?>
            
            <option value="<?php echo $reg['id']; ?>">
            <?php echo $reg['proyectoEs']; ?>
                </option>
            <?php
            }
            ?>                            
        </select>
       </fieldset><br>
    
        <fieldset>
          <select name="etapas_instancia_id" id="etapas_instancia_id" class="form-control" required>
        <option value="" disabled selected>SELECCIONE LA INSTANCIA:</option>
        <?php
            include("admRepo/partir/conexion.php");
            $cons = "SELECT * from etapas_instancia WHERE instancia IN ('Predefensa', 'Defensa')";
            $res = mysqli_query($con, $cons);
            while ($reg = mysqli_fetch_array($res)) {
            ?>                            
            <option value="<?php echo $reg['id']; ?>">
            <?php echo $reg['instancia']; ?>
                </option>
            <?php
            }  
            ?>                            
        </select>
        </fieldset>
    <br>
    <div class="form-group">
        <h5 class="text-primary card-title"><b>DESCRIPCION - RESUMEN / NO MAS DE 200 PALABRAS:</b></h5>
        <textarea class="form-control" name="descripcion" id="descripcion"rows="12" placeholder="Ingrese la descripción de su proyecto" required></textarea>
                </div>
                    <?php date_default_timezone_set('America/La_Paz');?>      
        <h5 class="text-primary card-title"><b>Fecha Actual:</b></h5>
        <input class="form-control" type="text" name="fecha_entrega" id="fecha_entrega"  value="<?php echo date('d-m-Y'); ?>" placeholder="Fecha actual" readonly required><br>

        <input hidden class="form-control" placeholder="GESTION" 
       type="number" name="gestion" id="gestion" placeholder="año de egreso (formato: YYYY)" required pattern="\d{4}" title="Ingrese un año válido(formato: YYYY)" maxlength="4" readonly oninput="this.value = this.value.slice(0, 4)"><br>
        <button type="submit"  class="btn btn-success btn-block btn-rounded">REGISTRAR</button>
    </form>

<?php } else { ?>
    <div class="alert alert-danger">Usted no puede editar.</div>
<?php } ?>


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


<script>
  // Obtener el elemento de entrada por su ID
  var gestionInput = document.getElementById('gestion');

  // Obtener el año actual
  var year = new Date().getFullYear();

  // Establecer el año actual como el valor predeterminado
  gestionInput.value = year;
</script>
<?php
include("partir/abajo.php");
?>