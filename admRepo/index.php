<?php
// include("partir/check.php");
if (isset($_GET['sw'])) {
  # code...
  $sw=$_GET['sw'];
} else {
  $sw=0;
}

if (isset($_GET['menu'])) {
  # code...
  $menu=$_GET['menu'];
} else {
  $menu=0;
}

if (isset($_COOKIE['recordar_usuario'])) {
  $recordar_usuario=$_COOKIE['recordar_usuario'];
} else {
  $recordar_usuario='';
}
if (isset($_COOKIE['recordar_contraseña'])) {
  $recordar_contraseña=$_COOKIE['recordar_contraseña'];
} else {
  $recordar_contraseña='';
}
?><!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>CelestialUI Admin</title>
  <!-- base:css -->
  <link rel="stylesheet" href="vendors/typicons.font/font/typicons.css">
  <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="images/favicon.png" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="content-wrapper d-flex align-items-center auth px-0">
        <div class="row w-100 mx-0">
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5">
              <center><div class="brand-logo">
                <img src="../assets/images/logo.png" width="10" height="160">
                <h4>INCOS - LA PAZ</h4>
              </div></center>
              <h4>Hola! bienvenido al administrador del repositorio</h4>
              <h6 class="font-weight-light">ingresa para continuar.</h6>
              <?php
              if($sw==1){
                  echo '<div class="alert alert-danger">
                  ERROR DE USUARIO, VUELVA A INTENTAR!
              </div>';
              }
              if($sw==2){
                  echo '<div class="alert alert-warning">
                  ERROR DE SESSION, VUELVA A INGRESAR!
              </div>';
              }
              if($sw==3){
                echo '<div class="alert alert-success">
                Cession Serrada
            </div>';
            }
            if($sw==10){
              echo '<div class="alert alert-danger">
              Aun no se encuentra habilitado
          </div>';
          }
            if($sw==100){
              echo '<div class="alert alert-success">
             ya se encuentra registrado
          </div>';
          }


          
            if($menu==100){
              echo '<div class="alert alert-success">
              <center> ya iso el registro correspondiente </center>
          </div>';
          }
          

      
          ?>

              <form class="user" method="POST" action="login.php">
                <div class="form-group">
                  <input type="text" class="form-control form-control-user" name="usuario" 
                  aria-describedby="emailHelp" placeholder="USUARIO..." value="<?=$recordar_usuario?>">
                </div>

                <div class="form-group">
                <div class="input-group">
                <input type="password" class="form-control form-control-user" name="contraseña" id="contraseña" placeholder="CONTRASEÑA..." value="<?=$recordar_contraseña?>">
                <div class="input-group-append">
                <button type="button" id="mostrar-contraseña" class="btn btn-outline-success" onclick="mostrarContrasena()">
                <i class="fas fa-eye" id="icono-ojo"></i>
      
      
</button>
    </div>
  </div>
</div>

                <!-- <div class="form-group">
                  <div class="custom-control custom-checkbox small">
                    <input type="checkbox" name="recordar" value="1" <?php if($recordar_usuario !=""){echo "checked";}?> class="custom-control-input" id="customCheck">
                    <label class="custom-control-label" for="customCheck">Recordar Contraseña
                    </label>
                  </div>
                </div> -->

                <div class="mt-3">
                  <button type="submit" class="btn btn-outline-primary btn-user btn-block">INGRESAR</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- base:js -->
  <script src="vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- inject:js -->
  <script src="js/off-canvas.js"></script>
  <script src="js/hoverable-collapse.js"></script>
  <script src="js/template.js"></script>
  <script src="js/settings.js"></script>
  <script src="js/todolist.js"></script>
  <!-- endinject -->
  
  <script>
function mostrarContrasena() {
  var campoContrasena = document.getElementById("contraseña");
  var botonMostrar = document.getElementById("mostrar-contraseña");
  var iconoOjo = document.getElementById("icono-ojo");

  if (campoContrasena.type === "password") {
    campoContrasena.type = "text";
    iconoOjo.classList.remove("fa-eye");
    iconoOjo.classList.add("fa-eye-slash");
  } else {
    campoContrasena.type = "password";
    iconoOjo.classList.remove("fa-eye-slash");
    iconoOjo.classList.add("fa-eye");
  }
}
</script>

</body>
</html>
