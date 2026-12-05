<?php
if(isset($_GET['menu'])){
    $menu=$_GET['menu'];
}
else{
    $menu=0;
}

?>


<!DOCTYPE html>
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
  </head>
  <body>
    
    <div class="container-scroller">
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
          
          <!-- <a class="navbar-brand brand-logo" href="index.html"><img src="images/logo.png" alt="logo" /></a> -->
          <a class="navbar-brand brand-logo-mini" href="index.html"><img src="images/logo-mini.svg" alt="logo"/></a>
          <button class="navbar-toggler navbar-toggler align-self-center d-none d-lg-flex" type="button" data-toggle="minimize">
            <span class="typcn typcn-th-menu"></span>
          </button>
        </div>

        
        <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
          <ul class="navbar-nav mr-lg-2">
            <li class="nav-item  d-none d-lg-flex">
              <a class="nav-link" href="#">
                
              </a>
            </li>
            <li class="nav-item  d-none d-lg-flex">
              <a class="nav-link active" href="#">
                Principal
              </a>
            </li>

            
            <li class="nav-item  d-none d-lg-flex">
              <a class="nav-link" href="#">
                
              </a>
            </li>
          </ul>
          <ul class="navbar-nav navbar-nav-right">
        
            <li class="nav-item nav-profile dropdown">
              <a class="nav-link dropdown-toggle  pl-0 pr-0" href="#" data-toggle="dropdown" id="profileDropdown">
                <i class="typcn typcn-user-outline mr-0"></i>
                <span class="nav-profile-name"><?=$usuarioC['cargo_id']?></span>
              </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                <!-- <a class="dropdown-item">
                <i class="typcn typcn-cog text-primary"></i>
                Settings
                </a> -->
                <a class="dropdown-item" href="salir.php"  data-toggl="modal" data-target="#logo">
                <i class="typcn typcn-power text-primary"></i>
                Cerrar Seccion
                </a>
              </div>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="typcn typcn-th-menu"></span>
          </button>
        </div>
      </nav>



      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_settings-panel.html -->
        <!-- <div11 class="theme-setting-wrapper">
          <div id="settings-trigger"><i class="typcn typcn-cog-outline"></i></div>
          <div id="theme-settings" class="settings-panel">
            <i class="settings-close typcn typcn-delete-outline"></i>
            <p class="settings-heading">SIDEBAR SKINS</p>
            <div class="sidebar-bg-options" id="sidebar-light-theme">
              <div class="img-ss rounded-circle bg-light border mr-3"></div>
              Light
            </div>
            <div class="sidebar-bg-options selected" id="sidebar-dark-theme">
              <div class="img-ss rounded-circle bg-dark border mr-3"></div>
              Dark
            </div>
            <p class="settings-heading mt-2">HEADER SKINS</p>
            <div class="color-tiles mx-0 px-4">
              <div class="tiles success"></div>
              <div class="tiles warning"></div>
              <div class="tiles danger"></div>
              <div class="tiles primary"></div>
              <div class="tiles info"></div>
              <div class="tiles dark"></div>
              <div class="tiles default border"></div>
            </div>
          </div>
        </div11> -->
        <!-- partial -->


        
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <div class="d-flex sidebar-profile">
              <div class="sidebar-profile-image">
                <img src="images/logo.png" alt="image">
                <span class="sidebar-status-indicator"></span>
              </div>
              <div class="sidebar-profile-name">
                <p class="sidebar-name">
                  Incos-la paz
                </p>
                <p class="sidebar-designation">
                  Welcome
                </p>
              </div>
            </div>
            
            <div class="nav-search">
              <div class="input-group">
                <input type="text" class="form-control" placeholder="Type to search..." aria-label="search" aria-describedby="search">
                <div class="input-group-append">
                  <span class="input-group-text" id="search">
                    <i class="typcn typcn-zoom"></i>
                  </span>
                </div>
              </div>
            </div>
            <p class="sidebar-menu-title">Dash menu</p>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="inicio.php">
              <i class="typcn typcn-device-desktop menu-icon"></i>
              <span class="menu-title">Dashboard <span class="badge badge-primary ml-3">New</span></span>
            </a>
          </li>
          <?php  if ($usuarioC['cargo_id']=="Directora" ){?>

            <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#tables" aria-expanded="false" aria-controls="tables">
              <i class="typcn typcn-th-small-outline menu-icon"></i>
              <span class="menu-title">CARGOS</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="tables">
              <ul class="nav flex-column sub-menu">
                <!-- <li class="nav-item"> <a class="nav-link" href="cargoRegistrar.php">Registrar Cargo</a></li> -->
                <li class="nav-item"> <a class="nav-link" href="cargoLista.php">listar de cargos</a></li>
                
              </ul>
            </div>
          </li>

          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
              <i class="typcn typcn-briefcase menu-icon"></i>
              <span class="menu-title">Administrativos</span>
              <i class="typcn typcn-chevron-right menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
              <ul class="nav flex-column sub-menu">
               <!-- <li class="nav-item"> <a class="nav-link" href="admRegistrar.php">Registrar Administrativo</a></li> -->
                <li class="nav-item"> <a class="nav-link" href="admLista.php">Lista Administrativos</a></li>                
                <!-- <li class="nav-item"> <a class="nav-link" href="licenciadosRegistrar.php">Registrar Licenciados</a></li> -->
                <li class="nav-item"> <a class="nav-link" href="liceLista.php">Lista Licenciados</a></li>                
                <!-- <li class="nav-item"> <a class="nav-link" href="usuarioinactivoAdministrativos.php">lista administrativos inactivos</a></li> --> 
              </ul>
            </div>
        
          <?php }?>

          <?php  if ($usuarioC['cargo_id']=="Directora" ||$usuarioC['cargo_id']=="Secretario" ){?>

            <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#error" aria-expanded="false" aria-controls="error">
              <i class="typcn typcn-globe-outline menu-icon"></i>
              <span class="menu-title">USUARIOS</span>
              <i class="menu-arrow"></i>
            </a>
            
            <div class="collapse" id="error">
         
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="usuarios.php"> Lista de Usuarios  </a></li>
                <!-- <li class="nav-item"> <a class="nav-link" href="pages/samples/error-500.html"> 500 </a></li> -->
              </ul>
              
            </div>
          </li>
            <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#form-elements" aria-expanded="false" aria-controls="form-elements">
              <i class="typcn typcn-film menu-icon"></i>
              <span class="menu-title">Formularios - Archivos</span>
              <i class="menu-arrow"></i>
            </a>
           
            <div class="collapse" id="form-elements">
              <ul class="nav flex-column sub-menu">
              
                <!-- <li class="nav-item"><a class="nav-link" href="archivosRegistrar.php">Registrar Proyecto</a></li> -->
                
                <li class="nav-item"><a class="nav-link" href="proyectoLista.php">Lista Formularios</a></li>
                <li class="nav-item"><a class="nav-link" href="historialEnvio.php">Historial de envios</a></li>
                <li class="nav-item"><a class="nav-link" href="archivosLista.php">Lista Archivos</a></li>
                
              </ul>
            </div>
          </li>  

            <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-advanced" aria-expanded="false" aria-controls="ui-advanced">
              <i class="typcn typcn-cog-outline menu-icon"></i>
              <span class="menu-title">Proyectos Repositorio</span>
              <i class="menu-arrow"></i>
            </a>
           
            <div class="collapse" id="ui-advanced" style>
              <ul class="nav flex-column sub-menu">
              
                <li class="nav-item"><a class="nav-link" href="proyec2022Registro.php">Registrar Proyecto - 2022</a></li>
                <li class="nav-item"><a class="nav-link" href="proyectoLista2022.php">Lista Proyectos 2022</a></li>
                <li class="nav-item"><a class="nav-link" href="proyectoLista2023.php">Lista Proyectos 2023</a></li>

                <!-- <li class="nav-item"><a class="nav-link" href="proyectoLista.php">Lista proyectos</a></li> -->
                
              </ul>
            </div>
          </li>

          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#icons" aria-expanded="false" aria-controls="icons">
              <i class="typcn typcn-compass menu-icon"></i>
              <span class="menu-title">Carrera</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="icons">
              <ul class="nav flex-column sub-menu">
              <!-- <li class="nav-item"> <a class="nav-link" href="carreraRegistrar.php">Crear Carrera</a></li> -->
                <li class="nav-item"> <a class="nav-link" href="carreraListar.php">Lista de Carreras</a></li>
              
                <!-- <li class="nav-item"> <a class="nav-link" href="pages/icons/mdi.html">Mdi icons</a></li> -->
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
              <i class="typcn typcn-user-add-outline menu-icon"></i>
              <span class="menu-title">MODALIDADES</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="auth">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="modalidadListar.php"> Lista de Modalidad </a></li>
                <!-- <li class="nav-item"> <a class="nav-link" href="modalidadRegistrar.php"> Registrar Modalidad </a></li> -->
              </ul>
            </div>
          </li>
          
          <?php
  }
  ?>

          <!-- <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#charts" aria-expanded="false" aria-controls="charts">
              <i class="typcn typcn-chart-pie-outline menu-icon"></i>
              <span class="menu-title">ESTUDIANTES</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="charts">
              <ul class="nav flex-column sub-menu">
              <?php  if ($usuarioC['cargo_id']=="Secretario" || $usuarioC['cargo_id']=="Directora" ){?>
                <li class="nav-item"> <a class="nav-link" href="">Registrar Estudiantes </a></li>
                
                <li class="nav-item"> <a class="nav-link" href="estudiantesListaActivos.php">Listar Estudiantes</a></li>
          
              </ul>
            </div>
          </li> -->

          <?php }?>
          <!-- <li class="nav-item">
            <a class="nav-link" href="pages/documentation/documentation.html">
              <i class="typcn typcn-document-text menu-icon"></i>
              <span class="menu-title">Documentation</span>
            </a>
          </li> -->
        </ul>
        <!-- <ul class="sidebar-legend">
          <li>
            <p class="sidebar-menu-title">Category</p>
          </li>
          <li class="nav-item"><a href="#" class="nav-link">#Sales</a></li>
          <li class="nav-item"><a href="#" class="nav-link">#Marketing</a></li>
          <li class="nav-item"><a href="#" class="nav-link">#Growth</a></li>
        </ul> -->
      </nav>

      <div class="main-panel">
        <div class="content-wrapper"> 
<!-- partial -->