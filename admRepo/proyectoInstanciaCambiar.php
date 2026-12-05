<?php
// proyectoInstanciaCambiar.php

if (isset($_GET['id']) && isset($_GET['instancia'])) {
    $id_Pro = $_GET['id'];
    $nuevaInstancia = $_GET['instancia'];

    include("partir/conexion.php");

    // Validar y escapar datos de entrada
    $id_Pro = mysqli_real_escape_string($con, $id_Pro);
    $nuevaInstancia = mysqli_real_escape_string($con, $nuevaInstancia);

    // Iniciar una transacción para asegurar que la operación se complete con éxito
    mysqli_begin_transaction($con);

    // Actualizar la instancia en la base de datos
    $updateQuery = "UPDATE proyectos_defensa SET etapas_instancia_id = '$nuevaInstancia' WHERE id_pro = '$id_Pro'";
    $result = mysqli_query($con, $updateQuery);

    if ($result) {
        // Commit la transacción
        mysqli_commit($con);

        // Obtener las opciones actualizadas del menú desplegable
        $selectOptions = obtenerOpcionesSelect($con, $id_Pro, $nuevaInstancia);
    
        // Devolver el array asociativo del select y el nombre del estudiante
        $responseArray = array('options' => $selectOptions);
        
        // Devolver el JSON
        echo json_encode($responseArray);
    } else {
        mysqli_rollback($con);
        echo "Error al actualizar la instancia: " . mysqli_error($con);
    }

    mysqli_close($con);
} else {
    echo "Parámetros no válidos.";
}

function obtenerOpcionesSelect($con, $id_Pro, $nuevaInstancia) {
    // Obtener las opciones actualizadas del menú desplegable
    $consultaInstancia = "SELECT * FROM etapas_instancia";
    $resultadoInstancia = mysqli_query($con, $consultaInstancia);

    $selectOptions = '';
    while ($rowInstancia = mysqli_fetch_assoc($resultadoInstancia)) {
        $selected = ($rowInstancia['id'] == $nuevaInstancia) ? 'selected' : '';
        $selectOptions .= '<option value="' . $rowInstancia['id'] . '" ' . $selected . '>' . $rowInstancia['instancia'] . '</option>';
    }

    return $selectOptions;
}


?>
