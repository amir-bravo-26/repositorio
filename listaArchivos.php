<?php include("partir/arriba.php")?>
<img src="assets/banne.jpg" alt="Banner" width="750" height="350">
    
<br><br>
  <div class="">
    <div class="container">
      <div class="row">
        <div class="col-lg-8">
          <div class="top-text header-text">
            <h6>Encuentra el Proyecto que Buscas</h6>
            <h2>Lista de Proyectos por Modalidades</h2>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="listing-page">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="naccs">
            <div class="grid">
              <div class="row">
              <!-- todas las modalidades -->
                <div class="col-lg-4">
                  <div class="menu">

                    <div class="first-thumb active">
                      <div class="thumb">
                        <span class="icon"><img src="assets/images/search-icon-01.png" alt=""></span>
                        Proyectos de Grado
                      </div>
                    </div>

                    <div>
                      <div class="thumb">                 
                        <span class="icon"><img src="assets/images/search-icon-02.png" alt=""></span>
                        Socio  Comunitario
                        <!-- &amp; -->
                      </div>
                    </div>

                    <div>
                      <div class="thumb">                 
                        <span class="icon"><img src="assets/images/search-icon-03.png" alt=""></span>
                         Emprendimiento Productivo
                      </div>
                    </div>

                    <div class="last-thumb">
                      <div class="thumb">                 
                        <span class="icon"><img src="assets/images/search-icon-04.png" alt=""></span>
                        Trabajo Dirijido Externo
                      </div>
                    </div>
                  </div>
                </div> 

                <div class="col-lg-8">
  <!-- proyecto de grado 2022  -->
                  <ul class="nacc">

                     <li class="active">
                     <!-- <div777 class="owl-carousel owl-listing"> -->
                       
                      <div>
                        <div class="col-lg-12">
                          <div class="">
                            <div class="item">
                              <div class="row">
                                
                              <?php
include("admRepo/partir/conexion.php");
$sql =  "SELECT pd.*, c.nombre_carrera as carrera, m.nombreM as modalidad
        FROM proyectos_repositorio pd
     
        INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        WHERE m.nombreM  = 'Proyecto de Grado'
        AND pd.estado = '1'";

$resultado = $con->query($sql);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
      
      echo '<div class="listing-item">';
      echo '<div class="left-image">';
      echo '<div class="listing-item">';
        echo '<a href="#">';
        echo '<iframe src="storage_Proyectos2022/' . $row['ruta'] .  '" width="100%" height="400px" frameborder="0" style="border:0" allowfullscreen></iframe>';
        echo '</a>';
        echo '<div class="hover-content">';
        echo '<div class="main-white-button">';
        echo '<a href="storage_Proyectos2022/' . $row['ruta'] .  '" target="_blank"><i class="fa fa-eye"></i> Ruta del archivo en PDF</a>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '<div class="col-lg-7">';  
        echo '<div class="right-content align-self-center">';
        echo '<a><h4>' . $row['titulo'] . '</h4></a>';
        echo '<span class="price">';
        echo '<h6>Autor: ' . $row['autor'] . '</h6>';
        echo ' Tutor: ' . $row['tutor'] . '</span>';
         
        ?>
        <?php
$descripcion = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
?>
<p>
<h6>Descripción:</h6>

    <?php echo $descripcion; ?>
    <?php if (strlen($row['descripcion']) > 100) { ?>
        <a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="<?= htmlspecialchars($row['descripcion']) ?>">Ver Más</a>
    <?php } ?>
</p><br>


                <?php
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Gestion: ' . $row['gestion']. '<br>' ;
        echo '<span class="info">Fecha Publicacion: ' . $row['fecha_publicacion'] ;
        
        echo '</div>';
        echo '</div>';
        echo '</div>';
       
    }
} else {
    echo '';
}
?> 

                              <?php
include("admRepo/partir/conexion.php");
$sql =  "SELECT pd.*, c.nombre_carrera as carrera, m.nombreM as modalidad
        FROM pro_repositorio22 pd
     
        INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        WHERE m.nombreM  = 'Proyecto de Grado'
        AND pd.estado = '1'";

$resultado = $con->query($sql);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {

      echo '<div class="listing-item">';
      echo '<div class="left-image">';
      echo '<div class="listing-item">';
        echo '<a href="#">';
        echo '<iframe src="storage_Proyectos2022/' . $row['ruta'] . $row['id'] . '.pdf" width="100%" height="400px" frameborder="0" style="border:0" allowfullscreen></iframe>';
        echo '</a>';
        echo '<div class="hover-content">';
        echo '<div class="main-white-button">';
        echo '<a href="storage_Proyectos2022/' . $row['ruta'] . $row['id'] . '.pdf" target="_blank"><i class="fa fa-eye"></i> Ruta del archivo en PDF</a>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '<div class="col-lg-7">';  
        echo '<div class="right-content align-self-center">';
        echo '<a href="#"><h4>' . $row['titulo'] . '</h4></a>';
        echo '<h6>Autor: ' . $row['autor'] . '</h6>';
        echo '<span class="price"><div >';
        echo '<img src="" alt=""></div> Tutor: ' . $row['tutor'] . '</span>';
       
        ?>
        <?php
$descripcion = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
?>
<p>
<h6>Descripción:</h6>

    <?php echo $descripcion; ?>
    <?php if (strlen($row['descripcion']) > 100) { ?>
        <a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="<?= htmlspecialchars($row['descripcion']) ?>">Ver Más</a>
    <?php } ?>
</p><br>


                <?php
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Gestion: ' . $row['gestion']. '<br>' ;
        echo '<span class="info">Fecha Publicacion: ' . $row['fecha_publicacion'] ;
        
        echo '</div>';
        echo '</div>';
        echo '</div>';

    }
} else {
    echo 'Aguarda ya Suviremos Proyectos para esta Modalidad: Proyecto de Grado';
}
?> 
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- </div777> -->
                    </li>

 <!-- proyecto de grado 2023 -->



 
                    
<!-- proyecto socio comunitario  2022 -->
<li>
<div>
<div class="col-lg-12">
<div class="">
<div class="item">
<div class="row">
<!-- <div33333 class="right-content align-self-center"> -->

<?php
include("admRepo/partir/conexion.php");
$sql =  "SELECT pd.*, c.nombre_carrera as carrera, m.nombreM as modalidad
        FROM proyectos_repositorio pd
             INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        WHERE m.nombreM  = 'Sociocomunitario Productivo'
        AND pd.estado = '1'";

$resultado = $con->query($sql);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
      
      echo '<div class="listing-item">';
      echo '<div class="left-image">';
      echo '<div class="listing-item">';
        echo '<a href="#">';
        echo '<iframe src="storage_Proyectos2022/' . $row['ruta'] .'" width="100%" height="400px" frameborder="5" style="border:0" allowfullscreen></iframe>';
        echo '</a>';
        echo '<div class="hover-content">';
        echo '<div class="main-white-button">';
        echo '<a href="storage_Proyectos2022/' . $row['ruta'] . '" target="_blank"><i class="fa fa-eye"></i> Ruta del archivo en PDF</a>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '<div class="col-lg-6">';  
        echo '<div class="right-content align-self-center">';
        echo '<a href="#"><h4>' . $row['titulo'] . '</h4></a>';
        echo '<h6>Autor: ' . $row['autor'] . '</h6>';
        echo '<span class="price"><div >';
        echo '<img src="" alt=""></div> Tutor: ' . $row['tutor'] . '</span>';
        
        ?>
        <?php
$descripcion = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
?>
<p>
<h6>Descripción:</h6>

    <?php echo $descripcion; ?>
    <?php if (strlen($row['descripcion']) > 100) { ?>
        <a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="<?= htmlspecialchars($row['descripcion']) ?>">Ver Más</a>
    <?php } ?>
</p><br>


                <?php
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Gestion: ' . $row['gestion']. '<br>' ;
        echo '<span class="info">Fecha Publicacion: ' . $row['fecha_publicacion'] ;
        
        echo '</div>';
        echo '</div>';
        echo '</div>';
       
    }
} else {
    echo '';
}
?> 

<?php
include("admRepo/partir/conexion.php");
$sql =  "SELECT pd.*, c.nombre_carrera as carrera, m.nombreM as modalidad
        FROM pro_repositorio22 pd
             INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        WHERE m.nombreM  = 'Sociocomunitario Productivo'
        AND pd.estado = '1'";

$resultado = $con->query($sql);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
   
      echo '<div class="listing-item">';
      echo '<div class="left-image">';
      echo '<div class="listing-item">';
        echo '<a href="#">';
        echo '<iframe src="storage_Proyectos2022/' . $row['ruta'] . $row['id'] . '.pdf" width="100%" height="400px" frameborder="5" style="border:0" allowfullscreen></iframe>';
        echo '</a>';
        echo '<div class="hover-content">';
        echo '<div class="main-white-button">';
        echo '<a href="storage_Proyectos2022/' . $row['ruta'] . $row['id'] . '.pdf" target="_blank"><i class="fa fa-eye"></i> Ruta del archivo en PDF</a>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '<div class="col-lg-6">';  
        echo '<div class="right-content align-self-center">';
        echo '<a href="#"><h4>' . $row['titulo'] . '</h4></a>';
        echo '<h6>Autor: ' . $row['autor'] . '</h6>';
        echo '<span class="price"><div >';
        echo '<img src="" alt=""></div> Tutor: ' . $row['tutor'] . '</span>';
        ?>
        <?php
$descripcion = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
?>
<p>
<h6>Descripción:</h6>

    <?php echo $descripcion; ?>
    <?php if (strlen($row['descripcion']) > 100) { ?>
        <a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="<?= htmlspecialchars($row['descripcion']) ?>">Ver Más</a>
    <?php } ?>
</p><br>


                <?php
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Gestion: ' . $row['gestion']. '<br>' ;
        echo '<span class="info">Fecha Publicacion: ' . $row['fecha_publicacion'] ;
        
        echo '</div>';
        echo '</div>';
        echo '</div>';
  
    }
} else {
    echo 'Aguarda ya Suviremos Proyectos para esta Modalidad: Sociocomunitario Productivo';
}
?> 
<!-- </div33333> -->
</div>
</div>
</div>
</div>
</div>
</li>

<!-- parte abajo socio comunitario -->

<!-- emprendimiento productivo 2022 -->

<li>
<div>
<div class="col-lg-12">
<div class="">
<div class="item">
<div class="row">
<!-- <div55 class="right-content align-self-center"> -->

<?php
include("admRepo/partir/conexion.php");
$sql =  "SELECT pd.*, c.nombre_carrera as carrera, m.nombreM as modalidad
        FROM proyectos_repositorio pd
     
        INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        WHERE m.nombreM  = 'Emprendimiento Productivo'
        AND pd.estado = '1'";

$resultado = $con->query($sql);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
     
      echo '<div class="listing-item">';
      echo '<div class="left-image">';
      echo '<div class="listing-item">';
        echo '<a href="#">';
        echo '<iframe src="storage_Proyectos2022/' . $row['ruta'] .  ' " width="100%" height="400px" frameborder="0" style="border:0" allowfullscreen></iframe>';
        echo '</a>';
        echo '<div class="hover-content">';
        echo '<div class="main-white-button">';
        echo '<a href="storage_Proyectos2022/' . $row['ruta'] . '" target="_blank"><i class="fa fa-eye"></i> Ruta del archivo en PDF</a>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '<div class="col-lg-7">';  
        echo '<div class="right-content align-self-center">';
        echo '<a href="#"><h4>' . $row['titulo'] . '</h4></a>';
        echo '<h6>Autor: ' . $row['autor'] . '</h6>';
        echo '<span class="price"><div >';
        echo '<img src="" alt=""></div> Tutor: ' . $row['tutor'] . '</span>';
        ?>
        <?php
$descripcion = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
?>
<p>
<h6>Descripción:</h6>

    <?php echo $descripcion; ?>
    <?php if (strlen($row['descripcion']) > 100) { ?>
        <a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="<?= htmlspecialchars($row['descripcion']) ?>">Ver Más</a>
    <?php } ?>
</p><br>


                <?php
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Gestion: ' . $row['gestion']. '<br>' ;
        echo '<span class="info">Fecha Publicacion: ' . $row['fecha_publicacion'] ;
        
        echo '</div>';
        echo '</div>';
        echo '</div>';
       
    }
} else {
    echo '';
}
?> 

<?php
include("admRepo/partir/conexion.php");
$sql =  "SELECT pd.*, c.nombre_carrera as carrera, m.nombreM as modalidad
        FROM pro_repositorio22 pd
     
        INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        WHERE m.nombreM  = 'Emprendimiento Productivo'
        AND pd.estado = '1'";

$resultado = $con->query($sql);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
  
      echo '<div class="listing-item">';
      echo '<div class="left-image">';
      echo '<div class="listing-item">';
        echo '<a href="#">';
        echo '<iframe src="storage_Proyectos2022/' . $row['ruta'] . $row['id'] . '.pdf" width="100%" height="400px" frameborder="0" style="border:0" allowfullscreen></iframe>';
        echo '</a>';
        echo '<div class="hover-content">';
        echo '<div class="main-white-button">';
        echo '<a href="storage_Proyectos2022/' . $row['ruta'] . $row['id'] . '.pdf" target="_blank"><i class="fa fa-eye"></i> Ruta del archivo en PDF</a>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '<div class="col-lg-7">';  
        echo '<div class="right-content align-self-center">';
        echo '<a href="#"><h4>' . $row['titulo'] . '</h4></a>';
        echo '<h6>Autor: ' . $row['autor'] . '</h6>';
        echo '<span class="price"><div >';
        echo '<img src="" alt=""></div> Tutor: ' . $row['tutor'] . '</span>';
?>
        <?php
$descripcion = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
?>
<p>
<h6>Descripción:</h6>

    <?php echo $descripcion; ?>
    <?php if (strlen($row['descripcion']) > 100) { ?>
        <a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="<?= htmlspecialchars($row['descripcion']) ?>">Ver Más</a>
    <?php } ?>
</p><br>


                <?php
            
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Gestion: ' . $row['gestion']. '<br>' ;
        echo '<span class="info">Fecha Publicacion: ' . $row['fecha_publicacion'] ;
        
        echo '</div>';
        echo '</div>';
        echo '</div>';

    }
} else {
    echo 'Aguarda ya Suviremos Proyectos para esta Modalidad: Emprendimiento Productivo';
}
?> 
<!-- </div55> -->
</div>
</div>
</div>
</div>
</div>
</li>
<!-- abajo emprendimiento productivo -->



<!-- trabajo dirigido -->
<li>
<div>
<div class="col-lg-12">
<div class="">
<div class="item">
<div class="row">
<div class="col-lg-12">
<div class="left-image">
  
<?php
include("admRepo/partir/conexion.php");
$sql =  "SELECT pd.*, c.nombre_carrera as carrera, m.nombreM as modalidad
        FROM proyectos_repositorio pd
     
        INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        WHERE m.nombreM  = 'Trabajo Dirigido Externo'
        AND pd.estado = '1'";

$resultado = $con->query($sql);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
     
      echo '<div class="listing-item">';
      echo '<div class="left-image">';
      echo '<div class="listing-item">';
        echo '<a href="#">';
        echo '<iframe src="storage_Proyectos2022/' . $row['ruta'] . '" width="100%" height="400px" frameborder="0" style="border:0" allowfullscreen></iframe>';
        echo '</a>';
        echo '<div class="hover-content">';
        echo '<div class="main-white-button">';
        echo '<a href="storage_Proyectos2022/' . $row['ruta'] . '" target="_blank"><i class="fa fa-eye"></i> Ruta del archivo en PDF</a>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '<div class="col-lg-7">';  
        echo '<div class="right-content align-self-center">';
        echo '<a href="#"><h4>' . $row['titulo'] . '</h4></a>';
        echo '<h6>Autor: ' . $row['autor'] . '</h6>';
        echo '<span class="price"><div >';
        echo '<img src="" alt=""></div> Tutor: ' . $row['tutor'] . '</span>';
        ?>
        <?php
$descripcion = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
?>
<p>
<h6>Descripción:</h6>

    <?php echo $descripcion; ?>
    <?php if (strlen($row['descripcion']) > 100) { ?>
        <a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="<?= htmlspecialchars($row['descripcion']) ?>">Ver Más</a>
    <?php } ?>
</p><br>


                <?php
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Gestion: ' . $row['gestion']. '<br>' ;
        echo '<span class="info">Fecha Publicacion: ' . $row['fecha_publicacion'] ;
        
        echo '</div>';
        echo '</div>';
        echo '</div>';
        
    }
} else {
    echo '';
}
?> 

<?php
include("admRepo/partir/conexion.php");
$sql =  "SELECT pd.*, c.nombre_carrera as carrera, m.nombreM as modalidad
        FROM pro_repositorio22 pd
     
        INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        WHERE m.nombreM  = 'Trabajo Dirigido Externo'
        AND pd.estado = '1'";

$resultado = $con->query($sql);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
     
      echo '<div class="listing-item">';
      echo '<div class="left-image">';
      echo '<div class="listing-item">';
        echo '<a href="#">';
        echo '<iframe src="storage_Proyectos2022/' . $row['ruta'] . $row['id'] . '.pdf" width="100%" height="400px" frameborder="0" style="border:0" allowfullscreen></iframe>';
        echo '</a>';
        echo '<div class="hover-content">';
        echo '<div class="main-white-button">';
        echo '<a href="storage_Proyectos2022/' . $row['ruta'] . $row['id'] . '.pdf" target="_blank"><i class="fa fa-eye"></i> Ruta del archivo en PDF</a>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '<div class="col-lg-7">';  
        echo '<div class="right-content align-self-center">';
        echo '<a href="#"><h4>' . $row['titulo'] . '</h4></a>';
        echo '<h6>Autor: ' . $row['autor'] . '</h6>';
        echo '<span class="price"><div >';
        echo '<img src="" alt=""></div> Tutor: ' . $row['tutor'] . '</span>';
        ?>
        <?php
$descripcion = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
?>
<p>
<h6>Descripción:</h6>

    <?php echo $descripcion; ?>
    <?php if (strlen($row['descripcion']) > 100) { ?>
        <a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="<?= htmlspecialchars($row['descripcion']) ?>">Ver Más</a>
    <?php } ?>
</p><br>


                <?php
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Gestion: ' . $row['gestion']. '<br>' ;
        echo '<span class="info">Fecha Publicacion: ' . $row['fecha_publicacion'] ;
        
        echo '</div>';
        echo '</div>';
        echo '</div>';
       
    }
} else {
    echo 'Aguarda ya Suviremos Proyectos para esta Modalidad: Trabajo Dirigido Externo';
}
?> 
</div>

</div>
</div>
</div>
</div>
</div>
</li>
<!--abajo trabajo dirigido -->
                    
                  </ul>
                  
                </div>    
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
   <!-- Modal -->
   <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Descripción Completa del Proyecto</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Aquí se mostrará la descripción completa del proyecto -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
// modal para la descripcion
    document.addEventListener("DOMContentLoaded", function() {
        var verMasLinks = document.querySelectorAll('.ver-mas');
        var modalBody = document.querySelector('.modal-body');

        verMasLinks.forEach(function(link) {
            link.addEventListener('click', function(event) {
                event.preventDefault();
                var descripcion = event.target.getAttribute('data-descripcion');
                modalBody.textContent = descripcion;
            });
        });
    });
</script>


  <script>
document.addEventListener("DOMContentLoaded", function () {
    var verMasBotones = document.querySelectorAll('.ver-mas');

    verMasBotones.forEach(function (boton) {
        boton.addEventListener('click', function (event) {
            var descripcionCompleta = event.target.getAttribute('data-descripcion');
            var descripcionElement = event.target.parentElement.querySelector('.descripcion');
            
            if (descripcionElement.innerHTML !== descripcionCompleta) {
                descripcionElement.innerHTML = descripcionCompleta;
                event.target.textContent = 'Ver Menos';
            } else {
                var descripcionCorta = descripcionCompleta.substring(0, 100) + '...';
                descripcionElement.innerHTML = descripcionCorta;
                event.target.textContent = 'Ver Más';
            }
        });
    });
});
</script>

  <?php include("partir/abajo.php")?>