<?php
include("partir/conexion.php");

$id = $_POST['id'];
$carrrera_id = $_POST['carrrera_id'];
// $carnet = $_POST['carnet'];
$nombre_lice = $_POST['nombre_lice'];


$consulta = "UPDATE licenciados SET 
nombre_lice = '$nombre_lice',
carrrera_id = '$carrrera_id'
-- carnet = '$carnet'
WHERE id = $id;
";

$resultado = mysqli_query($con, $consulta);

if ($resultado) {
    header("Location: liceLista.php?sw=3");
} else {
    echo "ERROR EN LA CONSULTA" . mysqli_error($con);
}
?>
