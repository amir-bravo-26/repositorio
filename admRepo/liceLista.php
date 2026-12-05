<?php
include("partir/check.php");
include("partir/conexion.php");
include("partir/arriba.php");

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

if (isset($_GET['sw'])) {
    $sw = $_GET['sw'];
} else {
    $sw = 0;
}
?>

<?php
if ($sw == 1) {
    echo '<div class="alert alert-danger">
    El Licenciado Ya Esta Registrado!
</div>';
}
if ($sw == 2) {
    echo '<div class="alert alert-warning">
    Registro Exitoso!
</div>';
}
if ($sw == 3) {
    echo '<div class="alert alert-warning">
    Modificacion Exitosa!
</div>';
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="text-secondary card-title"> <u>LISTA DE LICENCIADOS REGISTRADOS </u> &nbsp &nbsp &nbsp &nbsp
        <br><br>
        <a href="licenciadosRegistrar.php?menu=3" class=" btn  btn-rounded btn-outline-warning "> Agregar Licenciado</a></h1>
</div>

<!-- Agregar enlaces de paginación con JavaScript -->
<div class="pagination" id="pagination">
    <?php
    $total_resultados = mysqli_num_rows(mysqli_query($con, "SELECT * FROM licenciados"));
    $total_paginas = ceil($total_resultados / $resultados_por_pagina);

    for ($i = 1; $i <= $total_paginas; $i++) {
        echo "<a href='#' class='page-link' onclick='cargarPagina($i)'>$i</a> ";
    }
    ?>
</div><br>
<div class="table-container" id="table-container">
    <!-- Aquí se cargará la tabla dinámicamente mediante AJAX -->
    <?php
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
</div>
<br>
<!-- Agregar enlaces de paginación con JavaScript -->
<div class="pagination" id="pagination">
    <?php
    $total_resultados = mysqli_num_rows(mysqli_query($con, "SELECT * FROM licenciados"));
    $total_paginas = ceil($total_resultados / $resultados_por_pagina);

    for ($i = 1; $i <= $total_paginas; $i++) {
        echo "<a href='#' class='page-link' onclick='cargarPagina($i)'>$i</a> ";
    }
    ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    $(document).ready(function() {
        // Cargar la primera página al cargar la página inicialmente
        cargarPagina(1);
    });

    function cargarPagina(pagina) {
        // Usa AJAX para cargar dinámicamente los resultados de la página
        $.ajax({
            url: 'liceCarga.php',
            type: 'GET',
            data: { page: pagina },
            success: function(data) {
                $('#table-container').html(data);
            }
        });
    }
</script>

<?php
include("partir/abajo.php");
?>
