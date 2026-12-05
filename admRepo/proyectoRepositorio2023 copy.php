<?php
// Conectar a la base de datos (asegúrate de incluir las credenciales correctas)
include("partir/conexion.php");

// Obtener el id_proyecto de la solicitud GET
$idProyecto = isset($_GET['id_pro']) ? $_GET['id_pro'] : null;

if ($idProyecto !== null) {
    // Sanitizar el id_proyecto para evitar inyección de SQL
    $idProyecto = mysqli_real_escape_string($con, $idProyecto);

    // Obtener los datos del proyecto_defensa y el archivo asociado
    $selectQuery = "SELECT pd.*, e.nombreCompleto, ai.ruta, ai.tipo_documento
                    FROM proyectos_defensa pd
                    INNER JOIN estudiantes e ON pd.estudiantes_id = e.id
                    INNER JOIN archivosinsta ai ON pd.archivosinsta_id = ai.id
                    WHERE pd.id_pro = '$idProyecto'";
    $result = mysqli_query($con, $selectQuery);

    if ($result) {
        if ($row = mysqli_fetch_assoc($result)) {
            // Obtener los datos del proyecto_defensa
            $titulo = mysqli_real_escape_string($con, $row['titulo']);
            $estudiante_id = mysqli_real_escape_string($con, $row['nombreCompleto']);
            $ruta = mysqli_real_escape_string($con, $row['ruta']);
            $tipo_documento = mysqli_real_escape_string($con, $row['tipo_documento']);

            // Verificar si la ruta está vacía o no es accesible
            if (empty($ruta) || !file_exists($ruta)) {
                $response = ['status' => 'error', 'message' => 'La ruta del proyecto_defensa está vacía o no es accesible.'];
            } else {
                // Obtener la fecha actual
                $fechaActual = date("Y-m-d");

                // Generar la nueva ruta para la tabla proyectos_repositorio
                $nuevaRuta = "../ruta_proyecto_repositorio/"; // Cambiar esto según tus necesidades

                // Insertar los datos en la tabla proyectos_repositorio
                $insertQuery = "INSERT INTO proyectos_repositorio (titulo, autor, fecha_publicacion, ruta, tipo_documento) 
                                VALUES ('$titulo', '$estudiante_id', '$fechaActual', '$nuevaRuta', '$tipo_documento')";
                if (mysqli_query($con, $insertQuery)) {
                    // Éxito en la inserción
                    $nuevoIdRepositorio = mysqli_insert_id($con); // Obtener el nuevo ID generado

                    // Mover el archivo del proyecto_defensa a la nueva ruta del proyecto_repositorio
                    $nuevaRutaCompleta = $nuevaRuta . basename($ruta); // Ruta donde se moverá el archivo

                    // Verificar si el movimiento del archivo es exitoso
                    if (rename($ruta, $nuevaRutaCompleta)) {
                        // Éxito al mover el archivo
                        $response = ['status' => 'success', 'message' => 'Datos del proyecto enviado a proyectos_repositorio con éxito.', 'nuevo_id_repositorio' => $nuevoIdRepositorio];
                    } else {
                        // Error al mover el archivo
                        $response = ['status' => 'error', 'message' => 'Error al mover la ruta del proyecto: ' . error_get_last()['message']];
                    }
                } else {
                    // Error en la inserción
                    $response = ['status' => 'error', 'message' => 'Error al enviar los datos del proyecto a proyectos_repositorio: ' . mysqli_error($con)];
                }
            }
        } else {
            // No se encontró el proyecto_defensa con el id_pro proporcionado
            $response = ['status' => 'error', 'message' => 'Proyecto no encontrado.'];
        }
    } else {
        // Error en la consulta
        $response = ['status' => 'error', 'message' => 'Error al ejecutar la consulta: ' . mysqli_error($con)];
    }
} else {
    // No se proporcionó el id_proyecto
    $response = ['status' => 'error', 'message' => 'ID de proyecto no proporcionado.'];
}

// Devolver la respuesta como JSON
header('Content-Type: application/json');
echo json_encode($response);

// Cerrar la conexión a la base de datos
mysqli_close($con);
?>
