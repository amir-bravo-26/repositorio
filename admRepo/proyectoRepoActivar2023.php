<?php
include("partir/conexion.php");

// Obtener datos del cuerpo de la solicitud
$data = json_decode(file_get_contents("php://input"));

$id = $data->id;
$estado = $data->estado;

// Actualizar el estado en la base de datos
$query = "UPDATE proyectos_repositorio SET estado = $estado WHERE id_repo = $id";
$resultado = mysqli_query($con, $query);

if ($resultado) {
    // La actualización fue exitosa, enviar respuesta JSON al cliente
    echo json_encode(["success" => true, "estado" => $estado]);
} else {
    // Error al actualizar, enviar mensaje de error al cliente
    echo json_encode(["success" => false, "message" => "Error al actualizar el estado en la base de datos."]);
}

mysqli_close($con);
?>
