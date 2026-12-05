<?php
include("partir/check.php");
include("partir/conexion.php");
include("partir/arriba.php");

$estudiante = $_GET['estudiante']; // Recibimos el ID del estudiante desde la URL

// Consulta para obtener los archivos subidos por el estudiante
$consulta = "SELECT * FROM archivosinsta WHERE estudiante = '$estudiante'";
$resultado = mysqli_query($con, $consulta);
?>

<div class="container">
    <h1 class="mt-5">Archivos subidos por el estudiante</h1>

    <?php
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        // Obtener el título del primer archivo (suponiendo que todos los archivos tienen el mismo título)
        $fila = mysqli_fetch_assoc($resultado);
        $titulo = $fila['titulo'];
        mysqli_data_seek($resultado, 0); // Reiniciar el puntero del resultado
        
        echo "<h2>Título: $titulo</h2>";
        
        echo '<div class="row">';
        
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $nombreArchivo = $fila['tipo_documento'];
            $rutaArchivo = $fila['ruta'] . $fila['id'] . ".pdf"; // Suponiendo que los archivos se almacenan como PDF
    ?>
            <div class="col-md-4">
                <div class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title">Nombre del Archivo: <?php echo $nombreArchivo; ?></h5>
                        <a href="<?php echo $rutaArchivo; ?>" target="_blank" class="btn btn-primary">Descargar archivo</a>
                        <br>
                        <!-- Agregar una vista previa del archivo PDF -->
                        <embed src="<?php echo $rutaArchivo; ?>" type="application/pdf" width="100%" height="300px">
                    </div>
                </div>
            </div>
    <?php
        }
        
        echo '</div>';
    } else {
        echo "<p>No se encontraron archivos para este estudiante.</p>";
    }

    mysqli_close($con);
    ?>

    <a href="archivosLista.php" class="btn btn-outline-info mt-4">LISTA DE ARCHIVOS</a>
    <a href="proyectoLista.php" class="btn btn-outline-info mt-4">Lista Formulario</a>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<?php
include("partir/abajo.php");
?>
