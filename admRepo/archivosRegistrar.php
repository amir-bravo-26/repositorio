<?php
include("partir/check.php");
include("partir/arriba.php");
?>

<?php
// Obtén el nombre del usuario en línea
$nombreUsuario = $usuarioC['nombre'];

// Consulta para verificar si el usuario ya tiene archivos registrados
$consulta_archivos = "SELECT * FROM archivosinsta WHERE estudiante = '$nombreUsuario'";
$resultado_archivos = mysqli_query($con, $consulta_archivos);

// Si el usuario ya tiene archivos registrados, redirígelo a inicio.php
if (mysqli_num_rows($resultado_archivos) > 1) {
  echo '<script type="text/javascript">window.location.href="inicio.php?sw=1";</script>';
  exit();
}

ob_end_flush(); // Envía la salida almacenada al navegador
?>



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


<!-- Page Heading -->

<?php if ($usuarioC['cargo_id'] == "Egresado" || $usuarioC['cargo_id'] == "Estudiante"|| $usuarioC['cargo_id'] == "Directora") { ?>
    <form action="archivosGrabar.php" method="POST" enctype="multipart/form-data">
       
        <h5 class="text-primary card-title"><b>TITULO:</b></h5>
        <input type="text" name="titulo[]" required class="form-control"><br>
        <h5 class="text-primary card-title"><b>NOMBRE COMPLETO:</b></h5>
        <input type="text" name="estudiante" id="estudiante" class="form-control" readonly value="<?= $usuarioC['nombre'] ?>"><br>
        <!-- <h5 class="text-primary card-title"><b>DESCRIPCION:</b></h5> 
        <input type="text" name="descripcion" required class="form-control"><br>
        <h5 class="text-primary card-title"><b>CANTIDAD:</b></h5> 
        <input type="text" name="cantidad" required class="form-control"><br>
        <h5 class="text-primary card-title"><b>PRECIO UNITARIO:</b></h5>  -->
        <h5 class="text-primary card-title"><b>SUBIR ARCHIVOS REQUERIDOS:</b></h5>
        <input type="file" name="pdf[]" class="form-control" accept="application/pdf" multiple><br>
       
        <button type="submit" class="btn btn-success btn-block btn-rounded">REGISTRAR</button>
    </form>
<?php } else { ?>

    <div class="alert alert-danger">Usted no puede editar.</div>
<?php } ?>
<?php
include("partir/abajo.php");
?>

