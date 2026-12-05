<?php include("partir/arriba.php");
 include("partir/banner.php");

?>
  <!-- arriba -->

  <style>
        /* Estilo para la tarjeta */
        .card {
            width: 500px; /* Ancho de la tarjeta */
            padding: 50px;
            margin: 50px;
            background-color: #f0f0f0; /* Color de fondo */
            border: 1px solid #ddd; /* Borde */
            border-radius: 5px; /* Bordes redondeados */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Sombra */
        }

        h1, h2 {
            color: #3498db; /* Color del encabezado */
        }

        p {
            text-align: justify;
        }
    </style>


<br>



<center>
<div class="col-lg-10">
  <form id="search-form" name="gs" method="get" role="search" action="" style="color: black; background-color: lightblue; position: relative;">
    <div class="row">
      <div class="col-lg-3 align-self-center">
        <fieldset>
          <select name="carrrera_id" class="form-select" aria-label="Carrera" id="chooseCategory">
            <option selected disabled>Carrera </option>    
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
        </fieldset>
      </div>
      <div class="col-lg-3 align-self-center">
        <fieldset>
          <select name="modalidad_id" class="form-select" aria-label="Modalidad">
            <option selected disabled >Modalidad</option>
            <?php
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
      </div>
      <div class="col-lg-3 align-self-center">
        <fieldset>
          <input type="text" name="query" class="form-control" placeholder="Título, Autor o Tutor" autocomplete="on">
        </fieldset>
      </div>
      <div class="col-lg-3">
        <fieldset>
          <button type="submit" class="main-button"><i class="fa fa-search"></i> BUSCAR</button>
        </fieldset>
      </div>
    </div>
  </form>
</div>
</center>

<?php
include("admRepo/partir/conexion.php");


if(isset($_GET['carrrera_id']) || isset($_GET['modalidad_id']) || isset($_GET['query'])) {
  $carrrera_id = isset($_GET['carrrera_id']) ? mysqli_real_escape_string($con, $_GET['carrrera_id']) : null;
  $modalidad_id = isset($_GET['modalidad_id']) ? mysqli_real_escape_string($con, $_GET['modalidad_id']) : null;
  $query = isset($_GET['query']) ? mysqli_real_escape_string($con, $_GET['query']) : null;

  // Consulta para obtener documentos con la carrera y/o modalidad seleccionadas y coincidan con el término de búsqueda
  $cons = "SELECT proyectos_repositorio.*, carrrera.nombre_carrera AS nombre_carrera, modalidad.nombreM AS nombre_modalidad 
           FROM proyectos_repositorio
           INNER JOIN carrrera ON proyectos_repositorio.carrrera_id = carrrera.id
           INNER JOIN modalidad ON proyectos_repositorio.modalidad_id = modalidad.id
           WHERE estado = '1'";

  if($carrrera_id !== null) {
      $cons .= " AND proyectos_repositorio.carrrera_id = $carrrera_id";
  }

  if($modalidad_id !== null) {
      $cons .= " AND proyectos_repositorio.modalidad_id = $modalidad_id";
  }

  if($query !== null) {
      $cons .= " AND (proyectos_repositorio.titulo LIKE '%$query%'
                 OR proyectos_repositorio.autor LIKE '%$query%'
                 OR proyectos_repositorio.tutor LIKE '%$query%')";
  }

    $res = mysqli_query($con, $cons);

// Mostrar los resultados
if(mysqli_num_rows($res) > 0) {
  echo '<div class="col-lg-12">';
  
  while ($row = mysqli_fetch_array($res)) {
    echo '<hr>'; // Línea divisoria
      echo '<div class="row mb-3 project-container">'; // Añadido un contenedor específico para el proyecto
      // Lado izquierdo: iframe y enlace PDF
      echo '<div class="col-md-3">';
      echo '<iframe src="storage_Proyectos2022/' . $row['ruta'] .  '" width="90%" height="200px" frameborder="0" style="border:0" allowfullscreen></iframe>';
      echo '<div class="hover-content">';
      echo '<div class="main-white-button">';
      echo '<a href="storage_Proyectos2022/' . $row['ruta'] .  '" target="_blank"><i class="fa fa-eye"></i> Ruta del archivo en PDF</a>';
      echo '</div>';
      echo '</div>';
      echo '</div>'; // Cierre de col-md-6 para el lado izquierdo

      // Lado derecho: Detalles del proyecto
      echo '<div class="col-md-9">';
    
      echo '<div class="card-body">';
      echo '<ul class="list-unstyled">';
      echo '<li><strong>Titulo:</strong> ' . $row['titulo'] . '</li>'; // Agregado "Proyecto: " para mayor claridad
      echo '<p>';
      echo '<li><strong>Descripción:</strong> ' ;
      
      $descripcion_corta = strlen($row['descripcion']) > 200 ? substr($row['descripcion'], 0, 200) . '...' : $row['descripcion'];
     
      echo '<span class="descripcion">' . $descripcion_corta . '</span> <em>.</em>';
      if (strlen($row['descripcion']) > 200) {
        echo '<a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="' . htmlspecialchars($row['descripcion']) . '">Ver Más</a>';
      }
      echo '</li>';
      echo '</p>';
      echo '<li><strong>Autor:</strong> ' . $row['autor'] . '</li>'; // Sección de Autor
      echo '<li><strong>Tutor:</strong> ' . $row['tutor'] . '</li>';
      echo '<li><strong>Carrera:</strong> ' . $row['nombre_carrera'] . '</li>'; // Sección de Carrera
      echo '<li><strong>Modalidad:</strong> ' . $row['nombre_modalidad'] . '</li>';
      echo '<li><strong>Gestión:</strong> ' . $row['gestion'] . '</li>';
      echo '</ul>';
      echo '</div>'; // Cierre de div.card-body
      echo '</div>'; // Cierre de col-md-6 para el lado derecho
      echo '</div>'; // Cierre de div.row
      
  }

  echo '</div>'; // Cierre de col-lg-12
  
} else {
  echo '';
}
echo '<hr>'; // Línea divisoria
}

if(isset($_GET['carrrera_id']) || isset($_GET['modalidad_id']) || isset($_GET['query'])) {
  $carrrera_id = isset($_GET['carrrera_id']) ? mysqli_real_escape_string($con, $_GET['carrrera_id']) : null;
  $modalidad_id = isset($_GET['modalidad_id']) ? mysqli_real_escape_string($con, $_GET['modalidad_id']) : null;
  $query = isset($_GET['query']) ? mysqli_real_escape_string($con, $_GET['query']) : null;

  // Consulta para obtener documentos con la carrera y/o modalidad seleccionadas y coincidan con el término de búsqueda
  $cons = "SELECT pro_repositorio22.*, carrrera.nombre_carrera AS nombre_carrera, modalidad.nombreM AS nombre_modalidad 
           FROM pro_repositorio22
           INNER JOIN carrrera ON pro_repositorio22.carrrera_id = carrrera.id
           INNER JOIN modalidad ON pro_repositorio22.modalidad_id = modalidad.id
           WHERE estado = '1'";

  if($carrrera_id !== null) {
      $cons .= " AND pro_repositorio22.carrrera_id = $carrrera_id";
  }

  if($modalidad_id !== null) {
      $cons .= " AND pro_repositorio22.modalidad_id = $modalidad_id";
  }

  if($query !== null) {
      $cons .= " AND (pro_repositorio22.titulo LIKE '%$query%'
                 OR pro_repositorio22.autor LIKE '%$query%'
                 OR pro_repositorio22.tutor LIKE '%$query%')";
  }

    $res = mysqli_query($con, $cons);

// Mostrar los resultados
if(mysqli_num_rows($res) > 0) {
  echo '<div class="col-lg-12">';
  
  while ($row = mysqli_fetch_array($res)) {
    echo '<hr>'; // Línea divisoria
      echo '<div class="row mb-3 project-container">'; // Añadido un contenedor específico para el proyecto
      // Lado izquierdo: iframe y enlace PDF
      echo '<div class="col-md-3">';
      echo '<iframe src="storage_Proyectos2022/' . $row['ruta'] . $row['id'] . '.pdf" width="90%" height="200px" frameborder="0" style="border:0" allowfullscreen></iframe>';
      echo '<div class="hover-content">';
      echo '<div class="main-white-button">';
      echo '<a href="storage_Proyectos2022/' . $row['ruta'] . $row['id'] . '.pdf" target="_blank"><i class="fa fa-eye"></i> Ruta del archivo en PDF</a>';
      echo '</div>';
      echo '</div>';
      echo '</div>'; // Cierre de col-md-6 para el lado izquierdo

      // Lado derecho: Detalles del proyecto
      echo '<div class="col-md-9">';
    
      echo '<div class="card-body">';
      echo '<ul class="list-unstyled">';
      echo '<li><strong>Titulo:</strong> ' . $row['titulo'] . '</li>'; // Agregado "Proyecto: " para mayor claridad
      echo '<p>';
      echo '<li><strong>Descripción:</strong> ' ;
      
      $descripcion_corta = strlen($row['descripcion']) > 200 ? substr($row['descripcion'], 0, 200) . '...' : $row['descripcion'];
     
      echo '<span class="descripcion">' . $descripcion_corta . '</span> <em>.</em>';
      if (strlen($row['descripcion']) > 200) {
        echo '<a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="' . htmlspecialchars($row['descripcion']) . '">Ver Más</a>';
      }
      echo '</li>';
      echo '</p>';
      echo '<li><strong>Autor:</strong> ' . $row['autor'] . '</li>'; // Sección de Autor
      echo '<li><strong>Tutor:</strong> ' . $row['tutor'] . '</li>';
      echo '<li><strong>Carrera:</strong> ' . $row['nombre_carrera'] . '</li>'; // Sección de Carrera
      echo '<li><strong>Modalidad:</strong> ' . $row['nombre_modalidad'] . '</li>';
      echo '<li><strong>Gestión:</strong> ' . $row['gestion'] . '</li>';
      echo '</ul>';
      echo '</div>'; // Cierre de div.card-body
      echo '</div>'; // Cierre de col-md-6 para el lado derecho
      echo '</div>'; // Cierre de div.row
      
  }

  echo '</div>'; // Cierre de col-lg-12
  
} else {
  echo 'Espere un momento; pronto agregaremos el proyecto que estás buscando.';
}
echo '<hr>'; // Línea divisoria
}

?>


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



    <div class="recent-listing">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="section-heading">

        

          <div class="card">
        <h1>Bienvenido al Instituto Técnico Comercial Superior</h1>
        <h2>Misión:</h2>
        <p>La misión del Instituto Técnico Comercial Superior es brindar educación de calidad, formando profesionales técnicos altamente capacitados en áreas comerciales y empresariales, con sólidos valores éticos y compromiso social.</p>
        <h2>Visión:</h2>
        <p>Nuestra visión es ser reconocidos como una institución líder en la formación técnica y profesional en el ámbito comercial, contribuyendo al desarrollo socioeconómico del país mediante la formación de profesionales competentes y comprometidos con el éxito empresarial.</p>
    </div>



          <!-- <div111 class="owl-carousel owl-listing">
            
          </div111> -->
 

        <!-- ---- -->
      </div>
    </div>
  </div>
   </div>
  </div>
<?php include("partir/abajo.php");
?>