<?php
include("partir/conexion.php");

$idProyecto = isset($_GET['id_pro']) ? mysqli_real_escape_string($con, $_GET['id_pro']) : null;

if ($idProyecto !== null) {
    $selectQuery = "SELECT pd.*, e.nombreCompleto,ai.ruta, ai.tipo_documento,l.nombre_lice
                    FROM proyectos_defensa pd
                    INNER JOIN licenciados l ON pd.licenciados_id = l.id
                    INNER JOIN estudiantes e ON pd.estudiantes_id = e.id
                    INNER JOIN archivosinsta ai ON pd.archivosinsta_id = ai.id
                    WHERE pd.id_pro = '$idProyecto'";
    $result = mysqli_query($con, $selectQuery);

    if ($result && $row = mysqli_fetch_assoc($result)) {
        $ruta = mysqli_real_escape_string($con, $row['ruta']);
        $tipo_documento = mysqli_real_escape_string($con, $row['tipo_documento']);

        if (empty($ruta) || !is_dir($ruta)) {
            $response = ['status' => 'error', 'message' => 'La ruta del proyecto_defensa no es un directorio o no es accesible.'];
        } else {
            $nuevaRuta = "../repositorio2023/";

            // Obtén el ID del archivo asociado al proyecto
            $archivoId = $row['archivosinsta_id'];

            // Agregar título, descripción y tutor
            $titulo = $row['titulo'];  // Reemplaza con el título deseado
            $descripcion =$row['descripcion'];  // Reemplaza con la descripción deseada
            $tutor = $row['licenciados_id'];  
            $tutor2 = $row['nombre_lice']; 
            $estudiantes_id = $row['nombreCompleto'];
            $modalidad_id = $row['modalidad_id'];
            $carrrera_id = $row['carrrera_id'];
            $instancia = $row['etapas_instancia_id'];
            $proyectoes_id = $row['proyectoes_id'];
            
                // Obtener el nombre del licenciado
                $nombreLiceQuery = "SELECT nombre_lice FROM licenciados WHERE id = '$tutor'";
                $resultadoNombreLice = mysqli_query($con, $nombreLiceQuery);
                $filaNombreLice = mysqli_fetch_assoc($resultadoNombreLice);
                $nombreLice = $filaNombreLice['nombre_lice'];

                // Obtener el nombre de la modalidad
                $nombreModalidadQuery = "SELECT nombreM FROM modalidad WHERE id = '$modalidad_id'";
                $resultadoNombreModalidad = mysqli_query($con, $nombreModalidadQuery);
                $filaNombreModalidad = mysqli_fetch_assoc($resultadoNombreModalidad);
                $nombreModalidad = $filaNombreModalidad['nombreM'];

                // Obtener el nombre de la carrera
                $nombreCarreraQuery = "SELECT nombre_carrera FROM carrrera WHERE id = '$carrrera_id'";
                $resultadoNombreCarrera = mysqli_query($con, $nombreCarreraQuery);
                $filaNombreCarrera = mysqli_fetch_assoc($resultadoNombreCarrera);
                $nombreCarrera = $filaNombreCarrera['nombre_carrera'];

                // Obtener el nombre etapa instancia
                $nombreInstanciaQuery = "SELECT instancia FROM etapas_instancia WHERE id = '$instancia'";
                $resultadoNombreInstancia = mysqli_query($con, $nombreInstanciaQuery);
                $filaNombreInstancia = mysqli_fetch_assoc($resultadoNombreInstancia);
                $nombreInstancia = $filaNombreInstancia['instancia'];
                // Obtener el nombre proyectoEs
                $nombreTipoQuery = "SELECT proyectoEs FROM tipo_proyecto WHERE id = '$proyectoes_id'";
                $resultadoNombretipo = mysqli_query($con, $nombreTipoQuery);
                $filaNombreTipo = mysqli_fetch_assoc($resultadoNombretipo);
                $nombreTipo = $filaNombreTipo['proyectoEs'];

            // Recorre todos los archivos en la carpeta original y realiza las operaciones
            $archivos = scandir($ruta);
           
            // Bandera para saber si ya se procesó un archivo
            $archivoProcesado = false;

            foreach ($archivos as $archivo) {
                if ($archivo != "." && $archivo != ".." && !$archivoProcesado) {
                    $rutaArchivoOriginal = $ruta . '/' . $archivo;
                    $rutaNuevaCompleta = $nuevaRuta . $archivo;

                    // Verifica si el elemento es un archivo y no un directorio
                    if (is_file($rutaArchivoOriginal)) {

                        // Obtén el ID del archivo actual
                        $archivoActualId = pathinfo($archivo, PATHINFO_FILENAME);

                        // Compara el ID del archivo actual con el ID del proyecto
                        if ($archivoActualId == $archivoId) {

                            // Crea la estructura de carpetas si no existe en la nueva ubicación
                            if (!is_dir(dirname($rutaNuevaCompleta))) {
                                mkdir(dirname($rutaNuevaCompleta), 0777, true);
                            }
                            // Obtener la fecha actual y el año actual
                            $año_actual = date("Y");
                            date_default_timezone_set('America/La_Paz');
                            $fechaActual = date("Y-m-d");

                            // Registrar la eliminación en la tabla historial_proyectos
                            $historialQuery = "INSERT INTO historial_proyectos (titulo, descripcion,gestion,fecha_entrega,estudiante_nombre, modalidad, carrera, tipo_proyecto, etapas_instancia,fecha_actualizacion,tutor) 
                            VALUES ('$titulo',' $descripcion','$año_actual','$fechaActual','$estudiantes_id', '$nombreModalidad', '$nombreCarrera','$nombreTipo','$nombreInstancia', NOW(),'$nombreLice')";
                            $resultadoHistorial = mysqli_query($con, $historialQuery);
                        
                            // Inserta los datos en la nueva tabla
                            $insertQuery = "INSERT INTO proyectos_repositorio (titulo, descripcion, tutor,autor, gestion, fecha_publicacion, ruta, tipo_documento ,modalidad_id,carrrera_id,estado) 
                            VALUES ('$titulo', '$descripcion', '$tutor2', '$estudiantes_id','$año_actual', '$fechaActual', '$rutaNuevaCompleta', '$tipo_documento','$modalidad_id','$carrrera_id','1')";
                            if (mysqli_query($con, $insertQuery)) {
                                // Mueve el archivo con el mismo nombre a la nueva ruta
                                if (rename($rutaArchivoOriginal, $rutaNuevaCompleta)) {
                                    $archivoProcesado = true; // Marcar que ya se procesó un archivo
                                    $response = ['status' => 'success', 'message' => 'Datos del proyecto enviados a proyectos_repositorio con éxito.'];
                                } else {
                                    $response = ['status' => 'error', 'message' => 'Error al mover la ruta del proyecto.'];
                                }
                            } else {
                                $response = ['status' => 'error', 'message' => 'Error al enviar los datos del proyecto a proyectos_repositorio: ' . mysqli_error($con)];
                            }
                        } else {
                            // Mensaje de depuración: Puede agregar más información sobre por qué no es el archivo correcto
                            $response = ['status' => 'error', 'message' => 'El archivo no coincide con el ID del proyecto: ' . $archivo];
                        }
                    } else {
                        // Mensaje de depuración: Puede agregar más información sobre por qué no es un archivo válido
                        $response = ['status' => 'error', 'message' => 'El elemento no es un archivo válido: ' . $rutaArchivoOriginal];
                    }
                }
            }
            // Si no se procesó ningún archivo, muestra un mensaje de error
            if (!$archivoProcesado) {
                $response = ['status' => 'error', 'message' => 'No se encontró el archivo correspondiente al proyecto para procesar.'];
            }
            // if (unlink($rutaArchivoOriginal)) {
            $deleteQuery = "DELETE FROM archivosinsta WHERE id = '$archivoId'";
            $resultadoDelete = mysqli_query($con, $deleteQuery);

        }
    } else {
        $response = ['status' => 'error', 'message' => $result ? 'Proyecto no encontrado.' : 'Error al ejecutar la consulta: ' . mysqli_error($con)];
    }
} else {
    $response = ['status' => 'error', 'message' => 'ID de proyecto no proporcionado.'];
}

header('Content-Type: application/json');
echo json_encode($response);

mysqli_close($con);
?>
