<?php
// eliminarDefensa.php

include("partir/conexion.php");

$estudianteId = $_GET['estudiante_id'];

// Validar y sanear los datos del usuario (por ejemplo, utilizando mysqli_real_escape_string)
$estudianteId = mysqli_real_escape_string($con, $estudianteId);

// Obtener el nombre completo, la modalidad y la carrera del estudiante de las tablas estudiantes y proyectos_defensa
$estudianteQuery = "SELECT nombreCompleto FROM estudiantes WHERE id = '$estudianteId'";
$resultadoEstudiante = mysqli_query($con, $estudianteQuery);

if ($resultadoEstudiante && mysqli_num_rows($resultadoEstudiante) > 0) {
    $filaEstudiante = mysqli_fetch_assoc($resultadoEstudiante);
    $nombreEstudiante = $filaEstudiante['nombreCompleto'];

    // Obtener la modalidad y carrera del estudiante desde la tabla proyectos_defensa
    $modalidadCarreraQuery = "SELECT pd.titulo,pd.descripcion,pd.tutor,pd.gestion,pd.fecha_entrega, pd.modalidad_id, pd.carrrera_id,pd.proyectoes_id,pd.etapas_instancia_id,pd.licenciados_id 
                              FROM proyectos_defensa pd
                              WHERE pd.estudiantes_id = '$estudianteId'";
    $resultadoModalidadCarrera = mysqli_query($con, $modalidadCarreraQuery);

    if ($resultadoModalidadCarrera && mysqli_num_rows($resultadoModalidadCarrera) > 0) {
        $filaModalidadCarrera = mysqli_fetch_assoc($resultadoModalidadCarrera);
        $modalidadId = $filaModalidadCarrera['modalidad_id'];
        $carreraId = $filaModalidadCarrera['carrrera_id'];
        $titulo = $filaModalidadCarrera['titulo'];
        $proyectoes_id = $filaModalidadCarrera['proyectoes_id'];
        $etapas_instancia_id = $filaModalidadCarrera['etapas_instancia_id'];
        $descripcion = $filaModalidadCarrera['descripcion'];
        $tutor = $filaModalidadCarrera['licenciados_id'];
        $gestion = $filaModalidadCarrera['gestion'];
        $fecha_entrega = $filaModalidadCarrera['fecha_entrega'];

         // Obtener el nombre del licenciado
         $nombreLiceQuery = "SELECT nombre_lice FROM licenciados WHERE id = '$tutor'";
         $resultadoNombreLice = mysqli_query($con, $nombreLiceQuery);
         $filaNombreLice = mysqli_fetch_assoc($resultadoNombreLice);
         $nombreLice = $filaNombreLice['nombre_lice'];
        
        // Obtener el nombre de la modalidad
        $nombreModalidadQuery = "SELECT nombreM FROM modalidad WHERE id = '$modalidadId'";
        $resultadoNombreModalidad = mysqli_query($con, $nombreModalidadQuery);
        $filaNombreModalidad = mysqli_fetch_assoc($resultadoNombreModalidad);
        $nombreModalidad = $filaNombreModalidad['nombreM'];

        // Obtener el nombre de la carrera
        $nombreCarreraQuery = "SELECT nombre_carrera FROM carrrera WHERE id = '$carreraId'";
        $resultadoNombreCarrera = mysqli_query($con, $nombreCarreraQuery);
        $filaNombreCarrera = mysqli_fetch_assoc($resultadoNombreCarrera);
        $nombreCarrera = $filaNombreCarrera['nombre_carrera'];

        // Obtener el nombre proyectoEs
        $nombreTipoQuery = "SELECT proyectoEs FROM tipo_proyecto WHERE id = '$proyectoes_id'";
        $resultadoNombretipo = mysqli_query($con, $nombreTipoQuery);
        $filaNombreTipo = mysqli_fetch_assoc($resultadoNombretipo);
        $nombreTipo = $filaNombreTipo['proyectoEs'];

        // Obtener el nombre etapa instancia
        $nombreInstanciaQuery = "SELECT instancia FROM etapas_instancia WHERE id = '$etapas_instancia_id'";
        $resultadoNombreInstancia = mysqli_query($con, $nombreInstanciaQuery);
        $filaNombreInstancia = mysqli_fetch_assoc($resultadoNombreInstancia);
        $nombreInstancia = $filaNombreInstancia['instancia'];

        // Registrar la eliminación en la tabla historial_proyectos
        $historialQuery = "INSERT INTO historial_proyectos (titulo, descripcion,gestion,fecha_entrega,estudiante_nombre, modalidad, carrera, tipo_proyecto, etapas_instancia,fecha_actualizacion,tutor) VALUES ('$titulo',' $descripcion','$gestion','$fecha_entrega','$nombreEstudiante', '$nombreModalidad', '$nombreCarrera','$nombreTipo','$nombreInstancia', NOW(),'$nombreLice')";
        $resultadoHistorial = mysqli_query($con, $historialQuery);
       
        // Verificar si el estudiante existe en la tabla archivosinsta
        $verificacionQuery = "SELECT * FROM archivosinsta WHERE estudiante = '$nombreEstudiante'";
        $resultadoVerificacion = mysqli_query($con, $verificacionQuery);

        if (mysqli_num_rows($resultadoVerificacion) > 0) {
            // Si existen registros en archivosinsta para el estudiante, eliminarlos
            $deleteQuery = "DELETE FROM archivosinsta WHERE estudiante = '$nombreEstudiante'";
            $resultadoEliminacion = mysqli_query($con, $deleteQuery);

            // header("Location: proyectoLista.php?sw=1");

            if ($resultadoEliminacion) {
                // La eliminación fue exitosa
               
                $response = array('status' => 'success', 'message' => "Los registros del estudiante $nombreEstudiante en archivosinsta han sido eliminados correctamente");
                
            } else {
                // Error al ejecutar la consulta de eliminación
                $response = array('status' => 'error', 'message' => "Error al eliminar los registros de archivosinsta: " . mysqli_error($con));
            }
        } else {
            // No existen registros en archivosinsta para el estudiante
            $response = array('status' => 'info', 'message' => "No hay registros en archivosinsta para el estudiante $nombreEstudiante");
        }
    } else {
        // No se encontró la modalidad y carrera del estudiante en la tabla proyecto_defensa
        $response = array('status' => 'error', 'message' => "No se encontró la modalidad y carrera del estudiante con ID $estudianteId en la tabla proyecto_defensa");
    }
} else {
    // No se encontró el nombre completo del estudiante en la tabla estudiantes
    $response = array('status' => 'error', 'message' => "No se encontró el nombre completo del estudiante con ID $estudianteId en la tabla estudiantes");
}

echo json_encode($response);
?>