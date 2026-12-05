<?php
include("partir/conexion.php");

$directorio = "../storage_Proyectos2022/";
$titulo = strtoupper($_POST['titulo']); // Convertir todo el título a mayúsculas
$descripcion = $_POST['descripcion'];
$autor = ucwords(strtolower($_POST['autor']));// Convertir la primera letra de cada palabra a mayúscula
$tutor = ucwords($_POST['licenciados_id']);
$gestion = $_POST['gestion'];
$fecha_publicacion = $_POST['fecha_publicacion'];
$carrrera_id = $_POST['carrrera_id'];
$modalidad_id = $_POST['modalidad_id'];


// Obtener el nombre del licenciado
$nombreLiceQuery = "SELECT nombre_lice FROM licenciados WHERE id = '$tutor'";
$resultadoNombreLice = mysqli_query($con, $nombreLiceQuery);
$filaNombreLice = mysqli_fetch_assoc($resultadoNombreLice);
$nombreLice = $filaNombreLice['nombre_lice'];

// Convertir la fecha al formato 'Y-m-d'
$fecha_entrega_formato_correcto = DateTime::createFromFormat('d-m-Y', $fecha_publicacion)->format('Y-m-d');

// Verificar si se subió algún archivo
if (isset($_FILES['pdf']) && !empty($_FILES['pdf']['name'][0])) {
    $archivosSubidos = $_FILES['pdf'];
    
    // Recorremos los archivos subidos
    for ($i = 0; $i < count($archivosSubidos['name']); $i++) {
        $nombreArchivo = $archivosSubidos['name'][$i];
        $guardado = $archivosSubidos['tmp_name'][$i];
        
        // Obtener la extensión del archivo
        $extension = pathinfo($nombreArchivo, PATHINFO_EXTENSION);
        
        // Verificar si la extensión es PDF
        if (strtolower($extension) === "pdf") {
            $consulta = "INSERT INTO pro_repositorio22 (titulo,descripcion,autor,tutor,gestion,fecha_publicacion,estado, ruta, tipo_documento, carrrera_id,modalidad_id) 
            VALUES ('$titulo','$descripcion', '$autor','$nombreLice','$gestion','$fecha_entrega_formato_correcto','1','$directorio', '$nombreArchivo', '$carrrera_id','$modalidad_id')";
            
            $resultado = mysqli_query($con, $consulta);
            
            if ($resultado) {
                $ultimo_id = mysqli_insert_id($con);
        
                if (!file_exists($directorio)) {
                    mkdir($directorio, 0777, true);
                }
        
                if (move_uploaded_file($guardado, $directorio . $ultimo_id . ".pdf")) {
                    chmod($directorio . $ultimo_id . ".pdf", 0444);
                    echo "¡Archivo(s) subido(s) con éxito!";
                    header("Location: archivosLista.php?menu=300");
                } else {
                    echo "Error al subir el archivo.";
                }
            } else {
                echo "ERROR EN LA CONSULTA: " . mysqli_error($con);
            }
        } else {
            echo "El archivo seleccionado no es un PDF válido.";
        }
    }
} else {
    echo "Ningún archivo seleccionado para subir.";
}

// Redirigir a proyec2022Registro.php después de completar la operación
header("Location: proyec2022Registro.php?sw=1");
?>
