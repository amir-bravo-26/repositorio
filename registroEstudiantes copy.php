<?php include("partir/arriba.php")?>
<img src="assets/banne.jpg" alt="Banner" width="750" height="350">
    
<?php 
if (isset($_GET['sw'])) {
  # code...
  $sw=$_GET['sw'];
} else {
  $sw=0;
}

?>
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
                        <p>SU USUARIO ES SU CORREO ELECTRONICO Y LA CONTRASEÑA ES SU CEDULA DE IDENTIDAD</p></div>';
                    } if($sw==4000){
                      echo '<div class="alert alert-warning">
                      ERROR CORREO YA EXISTE, VERIFICAR POR FAVOR!
                  </div>';
                  }if($sw==4000){
                    echo '<div class="alert alert-warning">
                    El correo no contiene "@incoslapaz.org", VERIFIQUE POR FAVOR!
                </div>';
                }

                  
                  //   if($menu==100){
                  //     echo '<div class="alert alert-success">
                  //     <center> Usuario Registrado </center>
                  // </div>';
                  // }
                  ?>
</div></center>
<br><br><br><br><br>
  <div>
    <div class="container">
      <div class="row">
        <div class="col-lg-8">
          <div class="top-text header-text">
            <h6>Registrate con tus datos</h6>
            <h2>todos los datos tienen q ser correctos</h2>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="contact-page">
    <div class="container">
      <div class="row">
        <div class="col-lg-15">
          <div class="">
            <div class="row">
              <div class="col-lg-6">
                <div id="map">
                 <iframe src="GUIA DE PROYECTOS2022-II.pdf" width="100%" height="650px" frameborder="0" style="border:0" allowfullscreen></iframe>
               
                </div>
                
              </div>
              <div class="col-lg-6 align-self-center">
                <!-- formulario para agregar todo los datos  -->
                
              <form id="contact" action="admRepo/estudiantesgrabar.php" class="was-validated" method="POST">
                  <div class="row">
                    <div class="col-lg-4">
                      <fieldset>
                        <input class="form-control" type="text" name="paterno" id="paterno" placeholder="PATERNO"  required>
                      </fieldset>
                    </div>
                    <div class=" col-lg-4">
                      <fieldset>
                        <input  class="form-control" type="text" name="materno" id="materno" placeholder="MATERNO" required>
                      </fieldset>
                    </div>
                    <div class="col-lg-4">
                      <fieldset>
                        <input class="form-control" type="text" name="nombre" id="nombre" placeholder="NOMBRES" required>
                      </fieldset>
                    </div>
                    <div class="col-lg-6">
                      <fieldset>
                      <input class="form-control" type="number" name="carnet" id="carnet" placeholder="Cedula de identidad" required>
                      </fieldset>
                    </div>
                    <div class="col-lg-6">
                      <fieldset>
                      <select class="form-control" name="extencion" id="extencion" required>
                          <option value="" disabled selected>extencion CI</option>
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
                    </div>

                    <div class="col-lg-6">
                      <fieldset>
                      <!-- <h5 class="text-primary card-title"><b>ingrese la carrera:</b></h5> -->
                        <select name="carrrera_id" id="carrrera_id" class="form-control" required>
                        <option value="" disabled selected > ingrese la carrera:</option>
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
                        </select>
                        <!-- <input type="text" name="carrera_id" id="carrera_id" placeholder="ingrese la carrera" required=""> -->
                      </fieldset>
                    </div>

                    <div class="col-lg-6">
                      <fieldset>
                      <!-- <h5 class="text-primary card-title"><b>ingrese la carrera:</b></h5> -->
                        <select name="modalidad_id" id="modalidad_id" class="form-control" required>
                        <option value="" disabled selected>ingrese la modalidad:</option>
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
                    </div><br><br><br>
                    <div class="col-lg-12">
                      <fieldset>
                        <input class="form-control" type="text" name="tutor" id="turor" placeholder="Nombres del tutor" required="">
                      </fieldset>
                    </div>
                    <div class="col-lg-12">
                      <fieldset>
                        <input class="form-control" type="text" name="titulo_proyecto" id="titulo_proyecto"  placeholder="titulo del proyecto" required="">
                      </fieldset>
                    </div>

                    <div class="col-lg-6">
                      <fieldset>
                      <!-- <h5 class="text-primary card-title"><b>ingrese la carrera:</b></h5> -->
                        <select name="proyectoEs_id" id="proyectoEs_id" class="form-control" required>
                        <option value="" disabled selected > ingrese si el proyecto es:</option>
                        <?php
                            include("admRepo/partir/conexion.php");
                            $cons = "select * from proyectoes";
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
                        <!-- <input type="text" name="carrera_id" id="carrera_id" placeholder="ingrese la carrera" required=""> -->
                      </fieldset>
                    </div>

                    <div class="col-lg-6">
                      <fieldset>
                      <!-- <h5 class="text-primary card-title"><b>ingrese la carrera:</b></h5> -->
                      <select name="instancia_id" id="instancia_id" class="form-control" required>
                        <option value="" disabled selected>ingrese la instancia:</option>
                        <?php
                            include("admRepo/partir/conexion.php");
                            $cons = "select * from instancias";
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
                        <!-- <input type="text" name="carrera_id" id="carrera_id" placeholder="ingrese la carrera" required=""> -->
                      </fieldset>
                    </div><br><br><br>
                    <div class="col-lg-12">
                      <fieldset>
                        <input class="form-control" type="text" name="celular" id="celular"  placeholder="numero de celualr" required="">
                      </fieldset>
                    </div>
                    <div class="col-lg-12">
                      <fieldset>
                        <input class="form-control" type="text" name="año_egreso" id="año_egreso" placeholder="año de egreso" required pattern="\d{4}" title="Ingrese un año válido (formato: YYYY)">
                      </fieldset>
                    </div>
                    <div class="col-lg-12">
                      <fieldset>
                        <input class="form-control" type="text" name="correo" id="correo" pattern="[^ @]*@[^ @]*"  placeholder="ingrese su correo electronico" required>
                      </fieldset>
                    </div>
                    <div class="col-lg-12">
                      <fieldset>
                        <!-- <input type="text" name="email" id="email" pattern="[^ @]*@[^ @]*" placeholder="Your Email" required=""> -->
                        <input class="form-control" type="text" name="fecha" id="fecha" value="<?php echo date('d-m-Y'); ?>" placeholder="Fecha actual" readonly required>
                      </fieldset>
                    </div>
                    <div class="col-lg-12">
                      <fieldset>
                        
                        <button type="submit" id="form-submit" class="main-button "><i class="fa fa-paper-plane"></i> Send Message</button>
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



  
  <?php include("partir/abajo.php")?>