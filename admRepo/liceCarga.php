<?php
include("partir/conexion.php");

// Establecer el número de resultados por página
$resultados_por_pagina = 10;

// Determinar la página actual
if (isset($_GET['page'])) {
    $pagina_actual = $_GET['page'];
} else {
    $pagina_actual = 1;
}

// Calcular el inicio del conjunto de resultados para la página actual
$inicio = ($pagina_actual - 1) * $resultados_por_pagina;

// Consulta para obtener los resultados de la página actual
$consulta = "SELECT a.*, c.nombre_carrera as nombrec
            FROM licenciados a 
            INNER JOIN carrrera c ON a.carrrera_id=c.id
            LIMIT $inicio, $resultados_por_pagina";

$resultado = mysqli_query($con, $consulta);

// Generar la tabla HTML
?>
<table class="table table-bordered table-hover table-success">
    <tr>
        <td><center><h4>NOMBRE COMPLETO </center></td>
        <td><center><h4>CARRERA</center></td>
    </tr>
    <?php
    while ($dato = mysqli_fetch_array($resultado)) {
    ?>
        <tr>
            <td><?= $dato['nombre_lice'] ?></td>
            <td><?= $dato['nombrec'] ?></td>
            <td>
                <a href="liceEditar.php?id=<?= $dato['id'] ?>" class="btn btn-sm btn-rounded btn-outline-secondary">editar &nbsp</a>
                <a href="liceEliminar.php?id=<?= $dato['id'] ?>" onclick="return confirm('esta seguro de borrar este registro')" class="btn btn-sm btn-rounded btn-outline-primary">eliminar</a>
            </td>
        </tr>
    <?php
    }
    ?>
</table>
