<?php
include("partir/conexion.php");

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    $consulta = "SELECT * FROM archivosinsta WHERE id = $id";
    $resultado = mysqli_query($con, $consulta);

    if ($archivo = mysqli_fetch_assoc($resultado)) {
        $archivoRuta = $archivo['ruta'] . $archivo['id'] . ".pdf";
        
        if (file_exists($archivoRuta)) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $archivo['tipo_documento'] . '"');
            readfile($archivoRuta);
        } else {
            echo 'El archivo no existe en el servidor.';
        }
    } else {
        echo 'Archivo no encontrado en la base de datos.';
    }
} else {
    echo 'ID de archivo no válido.';
}
?>
