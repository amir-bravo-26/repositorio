<?php
// proyectoInstanciaCambiar.php

// Incluir archivo de conexión a la base de datos
include("partir/conexion.php");

// Obtener el id_pro y la nueva instancia de la solicitud
$id_pro = $_GET['id'];
$nuevaInstancia = $_GET['instancia'];

// Realizar la consulta para actualizar la instancia y verificar al mismo tiempo
$query = "UPDATE proyectos_defensa pd
          SET etapas_instancia_id = (SELECT id FROM etapas_instancia WHERE instancia = '$nuevaInstancia')
          WHERE pd.id_pro = $id_pro";

$result = mysqli_query($con, $query);

// Comprobar si la actualización fue exitosa
if ($result) {
    // Realizar la verificación y eliminación de datos en archivoinsta
    $verificarYEliminarQuery = "DELETE FROM archivoinsta
                                WHERE estudiante_id IN (SELECT estudiantes_id FROM proyectos_defensa WHERE id_pro = $id_pro)
                                AND instancia = '$nuevaInstancia'";

    $verificarYEliminarResult = mysqli_query($con, $verificarYEliminarQuery);

    // Comprobar si la verificación y eliminación fueron exitosas
    if ($verificarYEliminarResult) {
        $response = ['success' => true, 'message' => 'Instancia actualizada y datos en archivoinsta eliminados correctamente'];
    } else {
        $response = ['success' => false, 'message' => 'Error al verificar y eliminar datos en archivoinsta: ' . mysqli_error($con)];
    }
} else {
    $response = ['success' => false, 'message' => 'Error al actualizar la instancia: ' . mysqli_error($con)];
}

// Devolver la respuesta en formato JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
