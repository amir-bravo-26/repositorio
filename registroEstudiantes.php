<?php 

include("partir/arriba.php");

?>

<img src="assets/banne.jpg" alt="Banner" width="750" height="350">
    
<?php 
if (isset($_GET['sw'])) {
  # code...
  $sw=$_GET['sw'];
} else {
  $sw=0;
}

?>
<body oncontextmenu="return false " >
<!-- <body oncontextmenu="return false " onkeydown="return false"> -->
  

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<br><br>
<center>
<div class="col-lg-10 align-self-center">
                    <?php
                      if($sw==1000){
                          echo '<div class="alert alert-danger">
                          El Numero de Carnet Ya Esta Registrado!
                      </div>';
                      }
                      if($sw==2000){
                          echo '<div class="alert alert-warning">
                          ERROR EN EL CARNET  VERIFICAR POR FAVOR!
                      </div>';
                      }

                      if($sw==3000){
                        echo '<div class="alert alert-success">CREACION EXITOSA</div>'.
                        '<div class="alert alert-success">
                        <p>La habilitación para acceder al sistema estará disponible en aproximadamente 48 horas a partir de la fecha.</p></div>';
                    } if($sw==4000){
                      echo '<div class="alert alert-warning">
                      ERROR CORREO YA EXISTE, VERIFICAR POR FAVOR!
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
</div></center>



  <div class="contact-page">
    <div class="container">
      <div class="row">
        <div class="col-lg-15">
          <div class="">
            <div class="row">
              <div class="col-lg-6">
                <div id="map">
                  <h1>Guía de proyectos</h1>
                 <iframe src="GUIA DE PROYECTOS2022-II.pdf" width="100%" height="650px" frameborder="0" style="border:0" allowfullscreen></iframe>
               
                </div>
                
              </div>
              <div class="col-lg-6 align-self-center">
                <!-- formulario para agregar todo los datos  -->
                <h2>Ingrese sus datos para el registro</h2><br>
              <form id="contact" action="admRepo/estudiantesgrabar.php" class="was-validated" method="POST">
                  <div class="row">
                    <div class="col-lg-4">
                      <fieldset>
                        <input class="form-control" type="text" name="paterno" id="paterno" placeholder="PATERNO"  required onkeyup="generarUsuario()">
                      </fieldset>
                    </div>
                    <div class=" col-lg-4">
                      <fieldset>
                        <input  class="form-control" type="text" name="materno" id="materno" placeholder="MATERNO" onkeyup="generarUsuario()" >
                      </fieldset>
                    </div>
                    <div class="col-lg-4">
                      <fieldset>
                        <input class="form-control" type="text" name="nombre" id="nombre" placeholder="NOMBRES" required onkeyup="generarUsuario()">
                      </fieldset>
                    </div>
                    <div class="col-lg-6">
                      <fieldset>
                      <input class="form-control" type="number" name="carnet" id="carnet" placeholder="Cedula de Identidad" onchange="autocompletarUsuarioContraseña()" required>
                      </fieldset>
                    </div>
                    <div class="col-lg-6">
                      <fieldset>
                      <select class="form-control" name="extencion" id="extencion" required>
                          <option value="" disabled selected>Extencion Del CI</option>
                          <option value="La Paz">La Paz</option>
                          <option value="Cochabamba">Cochabamba</option>
                          <option value="Santa Cruz">Santa Cruz</option>
                          <option value="Oruro">Oruro</option>
                          <option value="Potosí">Potosí</option>
                          <option value="Tarija">Tarija</option>
                          <option value="Chuquisaca">Chuquisaca</option>
                          <option value="Beni">Beni</option>
                          <option value="Pando">Pando</option>
                        </select>
                      </fieldset>
                    </div>  <br><br>                 
                    
                    <div class="col-lg-6">
          <fieldset>
        <select name="cargo_id" id="cargo_id" class="form-control" required>
            <option value="" disabled selected>Estado Académico:</option>
            <?php
            include("admRepo/partir/conexion.php");

            // Modifica la consulta para filtrar los cargos de estudiantes y egresados
            $cons = "SELECT * FROM cargo WHERE nombre IN ('Estudiante', 'Egresado')";
            $res = mysqli_query($con, $cons);

            while ($reg = mysqli_fetch_array($res)) {
                ?>                            
                <option value="<?php echo $reg['id']; ?>">
                    <?php echo $reg['nombre']; ?>
                </option>
                <?php
            }
            ?>                            
        </select>
    </fieldset>


</div><br><br><br>

                    <div class="col-lg-12">
                      <fieldset>
                        <input class="form-control" type="number" name="celular" id="celular"  placeholder="Numero De Celular" required maxlength="8" oninput="this.value = this.value.slice(0, 8)">
                      </fieldset>
                    </div>
                    
                    <div class="col-lg-12">
                      <fieldset>
                        <input class="form-control" type="number" name="año_egreso" id="año_egreso" placeholder="año de egreso (formato: YYYY)" required pattern="\d{4}" title="Ingrese un año válido(formato: YYYY)" maxlength="4" oninput="this.value = this.value.slice(0, 4)">
                      </fieldset>
                    </div>

                    
                    <div class="col-lg-12">
                      <fieldset>
                        <input class="form-control" type="text" name="correo" id="correo" pattern="[^ @]*@[^ @]*"  placeholder="Ingrese su Correo Institucional" required>
                      </fieldset>
                    </div>
                    <div class="col-lg-12">
                      <fieldset>
                      <h6 class="text-dark card-title"><b>Usuario asignado por la inicial de los Apellidos y  Nombres:</b></h6> 
                        <input  type="text" name="usuario" id="usuario" placeholder="Tendra su usuario segun sus Apellidos y Nombres" readonly>
                      </fieldset>
                    </div>
                    <div class="col-lg-12">
                      <fieldset>
                      <h6 class="text-dark card-title"><b>Contraseña asignado por su Cedula de Identidad:</b></h6> 
                        <input  type="number" name="contraseña" id="contraseña"  placeholder="Tendra una Contraseña segun su Carnet" readonly >
                      </fieldset>
                    </div>

                    <div class="g-recaptcha" data-sitekey="6LdgBhMpAAAAAEeZ2WiVxIBhI8k_TvGuTllUKRl5"></div>

                    <p>Por favor, antes de registrarse, tenga en cuenta el nombre de usuario y la contraseña. Con esta información, podrá acceder al registro de su proyecto. Gracias.
                    </p><br><br><br><br><br>

                   
                    <div class="col-lg-12">
                      <fieldset>                        
                        <button type="submit" id="form-submit" class="main-button "><i class="fa fa-paper-plane"></i>Registrarse</button>
                      </fieldset>
                    </div>
                  </div>
                </form>
                

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
  </div>
  </body>

     <!-- <a rel="nofollow" href="https://www.paypal.me/templatemo" target="_blank">support us</a> -->
  <?php include("partir/abajo.php")?>

  <script>
    function generarUsuario() {
        // Obtener los valores de los campos de apellido paterno, materno y nombre
        var paterno = document.getElementById('paterno').value;
        var materno = document.getElementById('materno').value;
        var nombre = document.getElementById('nombre').value;

        // Tomar la inicial del apellido paterno y materno
        var inicialPaterno = paterno.charAt(0);
        var inicialMaterno = materno.charAt(0);

        // Obtener todos los nombres
        var nombres = nombre.split(' ');

        // Construir el usuario con las iniciales y todos los nombres
        var usuario = inicialPaterno + inicialMaterno + nombres.join('');

        // Asignar el usuario al campo correspondiente
        document.getElementById('usuario').value = usuario.toLowerCase(); // Convertir a minúsculas si es necesario
    }
</script>

<script>
    // Agrega la máscara de entrada para el número de teléfono
    $(document).ready(function () {
      $('#celular').inputmask('(999) 999-9999');
    });
  </script>

  <script>
    function autocompletarUsuarioContraseña() {
        var carnet = document.getElementById("carnet").value;
        var contraseña = document.getElementById("contraseña");

        // Asignar el valor del carnet al usuario y contraseña
         contraseña.value = carnet;
    }
</script>