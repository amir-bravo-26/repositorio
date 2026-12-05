<?php
include("partir/check.php");
include("partir/arriba.php");

if (isset($_GET['sw'])) {
  # code...
  $sw=$_GET['sw'];
} else {
  $sw=0;
}

?>
<center>
	<h2>
<img src="images/logo.png" width="80" height="110"> 
Instituto Técnico Comercial Superior de la Nación "Tte. Armando de Palacios" <BR>
Bienvenido
</h2> 
 </center><BR>
 <?php

// Consulta para Estudiantes
$consultaEstudiantes = "SELECT c.nombre as nombre_cargo, COUNT(e.cargo_id) as cantidad_estudiantes
FROM estudiantes e
JOIN cargo c ON e.cargo_id  = c.id
WHERE c.nombre = 'Estudiante'
GROUP BY e.cargo_id";

$resultadoEstudiantes = mysqli_query($con, $consultaEstudiantes);

// Consulta para Egresados
$consultaEgresados = "SELECT c.nombre as nombre_cargo, COUNT(e.cargo_id) as cantidad_egresados
FROM estudiantes e
JOIN cargo c ON e.cargo_id = c.id
WHERE c.nombre = 'Egresado'
GROUP BY e.cargo_id";

$resultadoEgresados = mysqli_query($con, $consultaEgresados);

// Incluir el estilo CSS
echo "<style>
        .estadistica {
            border: 2px solid #ddd;
            padding: 10px;
            margin: 5px;
            text-align: center;
            background-color: #22E3E6;
            border-radius: 5px;
            width: 200px;
            float: left; /* Para alinear los cuadros en línea */
        }
     </style>";

?>






<?php  
if ($usuarioC['cargo_id']=="Directora" ||$usuarioC['cargo_id']=="Secretario" ){
  
  // Verificar y mostrar resultados para Estudiantes
if ($resultadoEstudiantes && mysqli_num_rows($resultadoEstudiantes) > 0) {
  echo "<div class='estadistica'>";
  while ($row = mysqli_fetch_assoc($resultadoEstudiantes)) {
      $nombreCargo = $row['nombre_cargo'];
      $cantidadEstudiantes = $row['cantidad_estudiantes'];

      // Imprimir el resultado con el diseño de cuadro
      echo "<div> $cantidadEstudiantes: $nombreCargo Registrados</div>";
  }
  echo "</div>";
} else {
  echo "<div class='estadistica'>No se encontraron resultados para Estudiantes.</div>";
}

// Verificar y mostrar resultados para Egresados
if ($resultadoEgresados && mysqli_num_rows($resultadoEgresados) > 0) {
  echo "<div class='estadistica'>";
  while ($row = mysqli_fetch_assoc($resultadoEgresados)) {
      $nombreCargo = $row['nombre_cargo'];
      $cantidadEgresados = $row['cantidad_egresados'];

      // Imprimir el resultado con el diseño de cuadro
      echo "<div> $cantidadEgresados:  $nombreCargo Registrados</div>";
  }
  echo "</div>";
} else {
  echo "<div class='estadistica'>No se encontraron resultados para Egresados.</div>";
}
  ?>
    

<div class="container d-flex justify-content-center">
    <div class=" p-5 py-6">
        <div class="text-center"> 
        <!-- <iframe src="storage_Archivos/<?=$usuarioC['nombre']?>.pdf" width="100%" height="650px" frameborder="0" style="border:0" allowfullscreen></iframe> -->
		<!-- <?php
                        if(file_exists("storage_Archivos/".$usuarioC['id'].".pdf")){
                           ?>
                        <img width="200" class="rounded-circle" src="storage_Archivos/<?=$usuarioC['id']?>.pdf" <?=rand(0, 1000)?> alt="#" />
                        <?php
                        }
                        else{
                           ?>
                           <img width="200" class="rounded-circle" src="storage_Archivos/0.pdf" alt="#" />
                                 <?php
                        }
                        ?> -->


            <h3 class="mt-2"><?=$usuarioC['nombre'] ?></h3>
			<span class="mt-1 clearfix">Bienvenido</span>
			
			<div class="row mt-3 mb-3">
			
			  <div class="col-md-6">
				<h5>Usuario</h5>
				<span class="num"><?=$usuarioC['usuario']?></span>
			  </div>
			  <div class="col-md-6">
			  <h5>Nivel</h5>
				<span class="num"><?=$usuarioC['cargo_id']?></span>
			  </div>
			  <!-- <div class="col-md-12">
			  <h5>Id</h5>
				<span class="num"><?=$usuarioC['id']?></span>
			  </div> -->
			
			</div>
			
			<hr class="line">
			
			<!-- <small class="mt-4">I am an android developer working at google Inc at california,USA</small>
              <div class="social-buttons mt-5"> 
			   <button class="neo-button"><i class="fa fa-facebook fa-1x"></i> </button> 
			   <button class="neo-button"><i class="fa fa-linkedin fa-1x"></i></button> 
			   <button class="neo-button"><i class="fa fa-google fa-1x"></i> </button> 
			   <button class="neo-button"><i class="fa fa-youtube fa-1x"></i> </button>
			   <button class="neo-button"><i class="fa fa-twitter fa-1x"></i> </button>
			  </div> -->
			  
			 <div class="profile mt-5">
       <!-- <a href="usuarioActualizar.php" class="btn btn-sm btn-rounded btn-outline-info">View profile</a> -->
			 
		</div>
			   
        </div>
    </div>
</div>


<?php
  }
  ?>
<style>
    h1, h2, p {
        margin: 0;
        padding: 0;
    }

    .proyecto-container {
        border: 1px solid #ddd;
        background-color: #fff;
        padding: 20px;
        margin: 20px;
        width: 100%;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    form {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    input[type="text"], textarea {
        width: 100%;
        padding: 8px;
        margin-bottom: 10px;
        box-sizing: border-box;
        border: 1px solid #ccc;
        border-radius: 4px;
        resize: none;
    }

    input[type="text"][readonly] {
        background-color: #eee;
    }

    h1 {
        color: #4285f4;
    }

    h2 {
        color: #333;
    }

    /* Nueva clase para contenedor de columnas */
    .column-container {
        display: flex;
        justify-content: space-between;
    }

    /* Nueva clase para cada columna */
    .column {
        width: 48%; /* Ajusta según sea necesario, puedes probar diferentes valores */
    }
</style>



<?php  if ($usuarioC['cargo_id']=="Estudiante" ||$usuarioC['cargo_id']=="Egresado" ){?> 
	<h1 class="text-succes card-title"> Datos Del <span class="num"><?=$usuarioC['cargo_id']?></span>: <?=$usuarioC['nombre']?>   </h1>

  <?php
                      if($sw==1){
                          echo '<div class="alert alert-success">
                          Puede Descargar Su Formulario!
                      </div>';
                      }
                      if($sw==2000){
                          echo '<div class="alert alert-warning">
                          ERROR EN EL CARNET  VERIFICAR POR FAVOR!
                      </div>';
                      }

                      
                  ?>

<?php

// Obtener el nombre de usuario del estudiante que inició sesión
$nombreUsuario = $usuarioC['nombre'];

// Consultar los datos del estudiante y del proyecto en la tabla proyectos_defensa usando JOIN
$consultaProyectosDefensa = "SELECT pd.*, e.extencion,e.año_egreso,e.correo,l.nombre_lice, e.nombreCompleto AS nombreEstudiante, e.carnet,e.celular, c.nombre_carrera,m.nombreM,t.proyectoEs,ei.instancia 
                    FROM proyectos_defensa pd
              INNER JOIN estudiantes e ON pd.estudiantes_id = e.id
							INNER JOIN carrrera c ON pd.carrrera_id = c.id
							INNER JOIN modalidad m ON pd.modalidad_id = m.id
							INNER JOIN tipo_proyecto t ON pd.proyectoes_id = t.id
              INNER JOIN licenciados l ON pd.licenciados_id = l.id
							INNER JOIN etapas_instancia ei ON pd.etapas_instancia_id = ei.id
                            WHERE e.nombreCompleto = '$nombreUsuario'";
$resultadoProyectosDefensa = mysqli_query($con, $consultaProyectosDefensa);

// Consultar los datos del estudiante en la tabla archivosinsta
$consultaArchivosInsta = "SELECT * FROM archivosinsta WHERE estudiante = '$nombreUsuario'";
$resultadoArchivosInsta = mysqli_query($con, $consultaArchivosInsta);

// <!-- INICIO FORMUKARIO -->
// Mostrar los datos de proyectos_defensa
if ($resultadoProyectosDefensa && mysqli_num_rows($resultadoProyectosDefensa) > 0) {
    while ($datosProyecto = mysqli_fetch_assoc($resultadoProyectosDefensa)) {
        echo "<form>";
        echo "<div class='proyecto-container'>";
        echo "<h2>Formulario De Registro </h2>"; 
        // Organizar datos en dos columnas
        echo "<div class='column-container'>";
        echo "<div class='column'>";
        echo "<p>Nombre Completo del Estudiante: <input type='text' value='" . $datosProyecto['nombreEstudiante'] . "' readonly></p>";
        echo "</div>";
        echo "<div class='column'>";
       echo "<p>Cedula de Identidad: <input type='text' value='" . $datosProyecto['carnet'] .' '. $datosProyecto['extencion'] . "' readonly></p>";
        // Agregar más campos aquí según sea necesario
        echo "</div>";
      
		echo "</div>";

    echo "<p>Titulo del Proyecto: <textarea readonly rows='2'>" . $datosProyecto['titulo'] .
     "</textarea></p>";
     
		
		echo "<div class='column-container'>";
		echo "<div class='column'>";
        echo "<p>Correo Electronico: <input type='text' value='" . $datosProyecto['correo'] . "' readonly></p>";
        echo "<p>Tutor: <input type='text' value='" . $datosProyecto['nombre_lice'] . "' readonly></p>";
        echo "</div>";
		
		echo "<div class='column'>";
        echo "<p>Año Egreso: <input type='text' value='" . $datosProyecto['año_egreso'] . "' readonly></p>";
        echo "<p>Carrera: <input type='text' value='" . $datosProyecto['nombre_carrera'] . "' readonly></p>";
        echo "</div>";
        

		echo "</div>";
		
		echo "<div class='column-container'>";
		echo "<div class='column'>";
        echo "<p>Modalidad: <input type='text' value='" . $datosProyecto['nombreM'] . "' readonly></p>";
        echo "<p>Tipo de Proyecto: <input type='text' value='" . $datosProyecto['proyectoEs'] . "' readonly></p>";

		echo "</div>";

		echo "<div class='column'>";
        
		echo "<p>Instancia : <input type='text' value='" . $datosProyecto['instancia'] . "' readonly></p>";
		
		echo "<p>Fecha de Entrega: <input type='text' value='" . $datosProyecto['fecha_entrega'] . "' readonly></p>";
    
    echo "<p>Celular: <input type='text' value='" . $datosProyecto['celular'] . "' readonly></p>";
		echo "</div>";
     
		echo "</div>";
    
		echo "<p>Descripción del Proyecto: <textarea readonly rows='10'>" . $datosProyecto['descripcion'] .
     "</textarea></p>";
        // Resto del código...
        echo "</div>";
        echo "</form>";
    }
} else {
    echo "<p>No se encontraron proyectos en proyectos_defensa para el estudiante con nombre de usuario: $nombreUsuario</p>";
}

// Mostrar los datos de archivosinsta
if ($resultadoArchivosInsta && mysqli_num_rows($resultadoArchivosInsta) > 0) {
  echo "<h2>Proyectos de ArchivosInsta:</h2>";
  echo "<form>";
  echo "<div class='proyecto-container'>";
  echo "<h2>Proyecto en ArchivosInsta</h2>";

  $contador = 0;

  // Iterar sobre los datos de ArchivosInsta
  while ($datosArchivo = mysqli_fetch_assoc($resultadoArchivosInsta)) {
      // Mostrar solo si existe el campo 'tipo_documento'
      if (isset($datosArchivo['tipo_documento'])) {
          // Mostrar dos campos por fila
          if ($contador % 2 === 0) {
              echo "<div class='row'>";
          }

          echo "<div class='column'>";
          echo "<p>Archivo Subido: <input type='text' value='" . $datosArchivo['tipo_documento'] . "' readonly></p>";
          // Agregar más campos aquí según sea necesario
          echo "</div>";

          // Cerrar la fila después de mostrar dos campos
          if ($contador % 2 === 1) {
              echo "</div>";
          }

          $contador++;
      }
  }

  // Si quedó un campo sin cerrar en la última fila
  if ($contador % 2 === 1) {
      echo "</div>";
  }

  // Resto del código...
  echo "</div>"; // Cierre de proyecto-container
  echo "</form>";
} else {
  echo "<p>No se encontraron proyectos en archivosinsta para el estudiante con nombre de usuario: $nombreUsuario</p>";
}

?>

<a href="reporte/formularioEstudiantes.php" target="_blank" class="btn btn-sm btn-rounded btn-outline-info"> Imprimir formulario</a>

<?php }?>



<?php


include("partir/abajo.php");
?>
