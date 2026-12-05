    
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
        AND c.nombre_carrera = 'Comercio Internacional'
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
        echo '<a href="#"><h4>' . $row['titulo'] . '</h4></a>';
        echo '<h6>Autor: ' . $row['autor'] . '</h6>';
        echo '<span class="price"><div >';
        echo '<img src="" alt=""></div> Tutor: ' . $row['tutor'] . '</span>';
         echo '<p>';
        $descripcion_corta = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
        echo '<span class="details">Descripción: <span class="descripcion">' . $descripcion_corta . '</span> <em>.</em>';
        if (strlen($row['descripcion']) > 100) {
        echo '<a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="' . htmlspecialchars($row['descripcion']) . '">Ver Más</a>';
        }
        echo '</span>';
        echo '</p>';
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Fecha: ' . $row['fecha_publicacion']. '<br>' ;
        echo '<span class="info">Gestion: ' . $row['gestion'] ;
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
        AND c.nombre_carrera = 'Comercio Internacional'
        AND pd.estado = '1'";

$resultado = $con->query($sql);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
      echo '<div class="col-lg-12">'; 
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
         echo '<p>';
        $descripcion_corta = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
        echo '<span class="details">Descripción: <span class="descripcion">' . $descripcion_corta . '</span> <em>.</em>';
        if (strlen($row['descripcion']) > 100) {
        echo '<a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="' . htmlspecialchars($row['descripcion']) . '">Ver Más</a>';
        }
        echo '</span>';
        echo '</p>';
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Fecha: ' . $row['fecha_publicacion']. '<br>' ;
        echo '<span class="info">Gestion: ' . $row['gestion'] ;
        echo '</div>';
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
                    </li>

 <!-- proyecto de grado 2022-2023 -->



 
                    
<!-- proyecto socio comunitario  2022 -->
<li>
<div>
<div class="col-lg-12">
<div class="">
<div class="item">
<div class="row">
<div class="right-content align-self-center">
<!-- 2023 -->
<?php
include("admRepo/partir/conexion.php");
$sql =  "SELECT pd.*, c.nombre_carrera as carrera, m.nombreM as modalidad
        FROM proyectos_repositorio pd
     
        INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        WHERE m.nombreM  = 'Sociocomunitario Productivo'
        AND c.nombre_carrera = 'Comercio Internacional'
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
        echo '<a href="storage_Proyectos2022/' . $row['ruta'] .  '" target="_blank"><i class="fa fa-eye"></i> Ruta del archivo en PDF</a>';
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
         echo '<p>';
        $descripcion_corta = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
        echo '<span class="details">Descripción: <span class="descripcion">' . $descripcion_corta . '</span> <em>.</em>';
        if (strlen($row['descripcion']) > 100) {
        echo '<a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="' . htmlspecialchars($row['descripcion']) . '">Ver Más</a>';
        }
        echo '</span>';
        echo '</p>';
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Fecha: ' . $row['fecha_publicacion']. '<br>' ;
        echo '<span class="info">Gestion: ' . $row['gestion'] ;
        echo '</div>';
        echo '</div>';
        echo '</div>';
      
    }
} else {
    echo '';
}
?> 
<!-- 2022 -->
<?php
include("admRepo/partir/conexion.php");
$sql =  "SELECT pd.*, c.nombre_carrera as carrera, m.nombreM as modalidad
        FROM pro_repositorio22 pd
             INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        WHERE m.nombreM  = 'Sociocomunitario Productivo'
        AND c.nombre_carrera = 'Comercio Internacional'
        AND pd.estado = '1'";

$resultado = $con->query($sql);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
      echo '<div class="col-lg-12">'; 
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
         echo '<p>';
        $descripcion_corta = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
        echo '<span class="details">Descripción: <span class="descripcion">' . $descripcion_corta . '</span> <em>.</em>';
        if (strlen($row['descripcion']) > 100) {
        echo '<a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="' . htmlspecialchars($row['descripcion']) . '">Ver Más</a>';
        }
        echo '</span>';
        echo '</p>';
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Fecha: ' . $row['fecha_publicacion']. '<br>' ;
        echo '<span class="info">Gestion: ' . $row['gestion'] ;
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }
} else {
    echo 'Aguarda ya Suviremos Proyectos para esta Modalidad: Sociocomunitario Productivo';
}
?> 
</div>
</div>
</div>
</div>
</div>
</div>
</li>



<!-- emprendimiento productivo -->

<li>
<div>
<div class="col-lg-12">
<div class="">
<div class="item">
<div class="row">
<div class="right-content align-self-center">
<!-- 2023 -->
<?php
include("admRepo/partir/conexion.php");
$sql =  "SELECT pd.*, c.nombre_carrera as carrera, m.nombreM as modalidad
        FROM proyectos_repositorio pd
     
        INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        WHERE m.nombreM  = 'Emprendimiento Productivo'
        AND c.nombre_carrera = 'Comercio Internacional'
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
        echo '<a href="#"><h4>' . $row['titulo'] . '</h4></a>';
        echo '<h6>Autor: ' . $row['autor'] . '</h6>';
        echo '<span class="price"><div >';
        echo '<img src="" alt=""></div> Tutor: ' . $row['tutor'] . '</span>';
         echo '<p>';
        $descripcion_corta = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
        echo '<span class="details">Descripción: <span class="descripcion">' . $descripcion_corta . '</span> <em>.</em>';
        if (strlen($row['descripcion']) > 100) {
        echo '<a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="' . htmlspecialchars($row['descripcion']) . '">Ver Más</a>';
        }
        echo '</span>';
        echo '</p>';
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Fecha: ' . $row['fecha_publicacion']. '<br>' ;
        echo '<span class="info">Gestion: ' . $row['gestion'] ;
        echo '</div>';
        echo '</div>';
        echo '</div>';
      
    }
} else {
    echo '';
}
?> 
<!-- 2022 -->

<?php
include("admRepo/partir/conexion.php");
$sql =  "SELECT pd.*, c.nombre_carrera as carrera, m.nombreM as modalidad
        FROM pro_repositorio22 pd
     
        INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        WHERE m.nombreM  = 'Emprendimiento Productivo'
        AND c.nombre_carrera = 'Comercio Internacional'
        AND pd.estado = '1'";

$resultado = $con->query($sql);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
      echo '<div class="col-lg-12">'; 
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
         echo '<p>';
        $descripcion_corta = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
        echo '<span class="details">Descripción: <span class="descripcion">' . $descripcion_corta . '</span> <em>.</em>';
        if (strlen($row['descripcion']) > 100) {
        echo '<a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="' . htmlspecialchars($row['descripcion']) . '">Ver Más</a>';
        }
        echo '</span>';
        echo '</p>';
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Fecha: ' . $row['fecha_publicacion']. '<br>' ;
        echo '<span class="info">Gestion: ' . $row['gestion'] ;
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }
} else {
    echo 'Aguarda ya Suviremos Proyectos para esta Modalidad: Emprendimiento Productivo';
}
?> 
</div>
</div>
</div>
</div>
</div>
</div>
</li>



<!-- trabajo dirigido -->
<li>
<div>
<div class="col-lg-12">
<div class="">
<div class="item">
<div class="row">
<div class="col-lg-12">
<div class="left-image">
<!-- 2023 -->
<?php
include("admRepo/partir/conexion.php");
$sql =  "SELECT pd.*, c.nombre_carrera as carrera, m.nombreM as modalidad
        FROM proyectos_repositorio pd
     
        INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        WHERE m.nombreM  = 'Trabajo Dirigido Externo'
        AND c.nombre_carrera = 'Comercio Internacional'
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
        echo '<a href="#"><h4>' . $row['titulo'] . '</h4></a>';
        echo '<h6>Autor: ' . $row['autor'] . '</h6>';
        echo '<span class="price"><div >';
        echo '<img src="" alt=""></div> Tutor: ' . $row['tutor'] . '</span>';
         echo '<p>';
        $descripcion_corta = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
        echo '<span class="details">Descripción: <span class="descripcion">' . $descripcion_corta . '</span> <em>.</em>';
        if (strlen($row['descripcion']) > 100) {
        echo '<a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="' . htmlspecialchars($row['descripcion']) . '">Ver Más</a>';
        }
        echo '</span>';
        echo '</p>';
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Fecha: ' . $row['fecha_publicacion']. '<br>' ;
        echo '<span class="info">Gestion: ' . $row['gestion'] ;
        echo '</div>';
        echo '</div>';
        echo '</div>';
      
    }
} else {
    echo '';
}
?> 

<!-- 2022 -->
<?php
include("admRepo/partir/conexion.php");
$sql =  "SELECT pd.*, c.nombre_carrera as carrera, m.nombreM as modalidad
        FROM pro_repositorio22 pd
     
        INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        WHERE m.nombreM  = 'Trabajo Dirigido Externo'
        AND c.nombre_carrera = 'Comercio Internacional'
        AND pd.estado = '1'";

$resultado = $con->query($sql);

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
      echo '<div class="col-lg-12">'; 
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
         echo '<p>';
        $descripcion_corta = strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion'];
        echo '<span class="details">Descripción: <span class="descripcion">' . $descripcion_corta . '</span> <em>.</em>';
        if (strlen($row['descripcion']) > 100) {
        echo '<a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="' . htmlspecialchars($row['descripcion']) . '">Ver Más</a>';
        }
        echo '</span>';
        echo '</p>';
      
        echo ' Modalidad: ' . $row['modalidad'] ;
        echo '<br>' .' Carrera: ' . $row['carrera'] . '<br>'; 
        echo '<span class="info">Fecha: ' . $row['fecha_publicacion']. '<br>' ;
        echo '<span class="info">Gestion: ' . $row['gestion'] ;
        echo '</div>';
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
