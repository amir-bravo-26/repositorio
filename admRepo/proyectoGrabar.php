<?php
include("partir/conexion.php");

$titulo = $_POST['titulo'];
$estudiantes_id = $_POST['estudiantes_id'];
$descripcion = $_POST['descripcion'];
$licenciados_id = $_POST['licenciados_id'];
$gestion = $_POST['gestion'];
$fecha_entrega = $_POST['fecha_entrega'];
$modalidad_id = $_POST['modalidad_id'];
$carrrera_id = $_POST['carrrera_id'];
$proyectoes_id = $_POST['proyectoes_id'];
$archivosinsta_id = $_POST['archivosinsta_id'];
$etapas_instancia_id = $_POST['etapas_instancia_id'];

// Convertir la fecha al formato 'Y-m-d'
$fecha_entrega_formato_correcto = DateTime::createFromFormat('d-m-Y', $fecha_entrega)->format('Y-m-d');



// Insertar los valores en la tabla de proyectos
$insertQuery = "INSERT INTO proyectos_defensa (titulo, estudiantes_id, descripcion, licenciados_id, gestion, fecha_entrega, modalidad_id, carrrera_id, proyectoes_id, archivosinsta_id, etapas_instancia_id, estado) 
VALUES ('$titulo', '$estudiantes_id', '$descripcion', '$licenciados_id', '$gestion', '$fecha_entrega_formato_correcto', '$modalidad_id', '$carrrera_id', '$proyectoes_id', '$archivosinsta_id', '$etapas_instancia_id', '1')";

mysqli_query($con, $insertQuery);
header("Location: inicio.php");
?>
