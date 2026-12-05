<?php
include("admRepo/partir/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['carrrera_id'])) {
    $carreraId = $_POST['carrrera_id'];

    // Consulta para obtener licenciados por carrera
    $consultaLicenciados = "SELECT id, nombre_lice, carrrera_id FROM licenciados WHERE carrrera_id = '$carreraId'";
    $resultadoLicenciados = mysqli_query($con, $consultaLicenciados);

    $licenciados = array();

    while ($row = mysqli_fetch_assoc($resultadoLicenciados)) {
        $licenciados[] = array('id' => $row['id'], 'nombre_lice' => $row['nombre_lice'], 'carrera' => obtenerNombreCarrera($con, $row['carrrera_id']));
    }

    echo json_encode($licenciados);
} else {
    echo json_encode(array('error' => 'Invalid Request'));
}

function obtenerNombreCarrera($conexion, $carreraId) {
    $consultaCarrera = "SELECT nombre_carrera FROM carrrera WHERE id = '$carreraId'";
    $resultadoCarrera = mysqli_query($conexion, $consultaCarrera);

    if ($row = mysqli_fetch_assoc($resultadoCarrera)) {
        return $row['nombre_carrera'];
    }

    return '';
}
?>
