<?php
include("partir/check.php");
include("partir/arriba.php");

?>

<h1>Historial de Envios</h1>

<div class="table-responsive">
    <div>
        <form method="GET" action="">
            <div class="input-group mb-3">
                <select name="filtro" class="form-control col-lg-2">
                    <option value="estudiante">Nombre Estudiante</option>
                    <option value="instancia">Instancia</option>
                    <option value="carrera">Carrera</option>                        
                        <option value="modalidad">Modalidad</option>
                        <option value="tutor">Tutor</option>
                        <option value="titulo">Titulo Proyecto</option>
                        
                </select>
                <input class="form-control col-lg-2" type="text" name="buscar" placeholder="Buscar">
                <div class="input-group-append">
                    <button class="btn btn-rounded btn-outline-info ml-2" type="submit">Buscar</button>
                    <button class="btn btn-rounded btn-outline-secondary ml-2" type="button" onclick="limpiarBusqueda()">Actualizar Datos</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Agrega este botón para generar el informe -->
<form method="POST" action="reporte/ReportesRepositorio/historial.php" target="_blank">
    <input type="hidden" name="filtro" value="<?php echo isset($_GET['filtro']) ? $_GET['filtro'] : ''; ?>">
    <input type="hidden" name="buscar" value="<?php echo isset($_GET['buscar']) ? $_GET['buscar'] : ''; ?>">
    <button class="btn btn-sm btn-rounded btn-outline-info" type="submit">Generar Informe</button>
</form><br>

<table class="table table-bordered table-hover table-info table-responsive">
    <thead>
        <tr>
            <th>Título</th>
            <th>Descripción</th>
            <th>Autor</th>
            <th>Tutor</th>
            <th>Fecha Entrega</th>
            <th>Carrera</th>
            <th>Modalidad</th>
            <th>ProyectoEs</th>
            <th>Instancias</th>
            <th>Fecha de Actualizacion</th>
        </tr>
    </thead>

    <?php
    include("partir/conexion.php");

    $selectQuery = "SELECT h.*  FROM historial_proyectos h";

    if (isset($_GET['buscar']) && !empty($_GET['buscar']) && isset($_GET['filtro']) && !empty($_GET['filtro'])) {
        $filtro = $_GET['filtro'];
        $buscar = $_GET['buscar'];

        switch ($filtro) {
            case 'estudiante':
                $selectQuery .= " WHERE h.estudiante_nombre LIKE '%$buscar%'";
                break;
                case 'instancia':
                    $selectQuery .= " WHERE h.etapas_instancia LIKE '%$buscar%'";
                    break;

                    case 'modalidad':
                        $selectQuery .= " WHERE h.modalidad LIKE '%$buscar%'";
    
                        break;
    
                    case 'tutor':
                        $selectQuery .= " WHERE h.tutor LIKE '%$buscar%'";
                        break;
                    case 'titulo':
                        $selectQuery .= " WHERE h.titulo LIKE '%$buscar%'";
                        break;
                        case 'carrera':
                            $selectQuery .= " WHERE h.carrera LIKE '%$buscar%'";
                            break;
        }
    }

    $result = mysqli_query($con, $selectQuery);
    while ($row = mysqli_fetch_assoc($result)) {
    ?>
        <tr id="fila-<?= $row['id_historial'] ?>">
            <td><?= $row['titulo'] ?></td>
            <td>
                <?php echo strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion']; ?>
                <?php if (strlen($row['descripcion']) > 100) { ?>
                    <a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="<?= htmlspecialchars($row['descripcion']) ?>">Ver Más</a>
                <?php } ?>
            </td>
            <td><?= $row['estudiante_nombre'] ?></td>
            <td><?= $row['tutor'] ?></td>
            <td><?= $row['fecha_entrega'] ?></td>
            <td><?= $row['carrera'] ?></td>
            <td><?= $row['modalidad'] ?></td>
            <td><?= $row['tipo_proyecto'] ?></td>
            <td><?= $row['etapas_instancia'] ?></td>
            <td><?= $row['fecha_actualizacion'] ?></td>
        </tr>
    <?php } ?>
</table>


<br><br>
   <!-- Modal -->
   <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Descripción Completa del Proyecto</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Aquí se mostrará la descripción completa del proyecto -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    


<script>
function limpiarBusqueda() {
    // Restablecer los valores de los campos de filtro y búsqueda
    document.querySelector('select[name="filtro"]').value = '';
    document.querySelector('input[name="buscar"]').value = '';

    // Redireccionar a la página sin parámetros de búsqueda
    window.location.href = 'historialEnvio.php';
}

// modal para la descripcion
    document.addEventListener("DOMContentLoaded", function() {
        var verMasLinks = document.querySelectorAll('.ver-mas');
        var modalBody = document.querySelector('.modal-body');

        verMasLinks.forEach(function(link) {
            link.addEventListener('click', function(event) {
                event.preventDefault();
                var descripcion = event.target.getAttribute('data-descripcion');
                modalBody.textContent = descripcion;
            });
        });
    });
</script>




<?php
include("partir/abajo.php");
?>