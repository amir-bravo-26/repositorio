<?php
include("partir/check.php");
include("partir/conexion.php");
include("partir/arriba.php");

// Realiza una consulta para obtener el campo "tipo_documento" agrupado por estudiante
$consulta = "SELECT id, estudiante, GROUP_CONCAT( tipo_documento SEPARATOR ' / ') AS tipos_documento, titulo FROM archivosinsta GROUP BY estudiante";
$resultado = mysqli_query($con, $consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Tipos de Documento por Estudiante</title>
    <style>
       table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #33FFDD; /* Verde claro para la cabecera */
        }

        tr:nth-child(even) {
            background-color: #e6ffe6; /* Verde más suave para filas pares */
        }

        tr:nth-child(odd) {
            background-color: #d9ffd9; /* Verde aún más suave para filas impares */
        }
    </style>
</head>
<body>
    <h1>Lista de Tipos de Documento por Estudiante</h1>
    <table>
        <tr>
        <!-- <th>id</th> -->
        <th>Título</th>
            <th>Estudiante</th>
            <th>Archivos Suvidos</th>
            <!-- <th>Instancias</th> -->
            <th>accion</th>
            
        </tr>
        <?php
        // Itera a través de los resultados y muestra cada estudiante con sus tipos de documento y el título en la tabla
        while ($fila = mysqli_fetch_assoc($resultado)) {
            echo "<tr>";
            // echo "<td>" . $fila['id'] . "</td>";
            echo "<td>" . $fila['titulo'] . "</td>";
            echo "<td>" . $fila['estudiante'] . "</td>";
            echo "<td>" . $fila['tipos_documento'] . "</td>";
            
            
        ?>
        <td>
        <a href="archivo_estudiante.php?estudiante=<?=$fila['estudiante']?>" 
        class="btn btn-sm btn-rounded btn-outline-info">VER ARCHIVOS</a>
            </td>

        <?php
        echo "</tr>";
        }
        ?>
       
    </table>
</body>
</html>

<?php
// Cierra la conexión a la base de datos
mysqli_close($con);
include("partir/abajo.php");
?>
