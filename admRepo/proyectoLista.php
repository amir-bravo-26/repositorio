<?php
include("partir/check.php");
include("partir/arriba.php");

?>

<h1>Lista de Usuarios que Completaron el Formulario</h1>


<div class="table-responsive">    
        <div>
            <form method="GET" action="">
                <div class="input-group mb-3">
                    <select name="filtro" class="form-control col-lg-2" >
                    <option value="estudiante">Nombre del Estudiante</option>
                        <option value="carrera">Carrera</option>                        
                        <option value="modalidad">Modalidad</option>
                        <option value="liceN">Tutor</option>
                        <option value="titulo">Titulo Proyecto</option>
                        <option value="instancia">Instancia</option>

                        <!-- <option value="estado">Estado</option> -->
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

    <!-- <a href="usuarioinactivoEstudiante.php" class="btn btn-sm btn-rounded btn-outline-info"> LISTA DE INACTIVOS</a> -->

    <!-- Agrega este botón para generar el informe -->

<form method="POST" action="reporte/ReportesRepositorio/formularioProyecto.php" target="_blank">
    <input type="hidden" name="filtro" value="<?php echo isset($_GET['filtro']) ? $_GET['filtro'] : ''; ?>">
    <input type="hidden" name="buscar" value="<?php echo isset($_GET['buscar']) ? $_GET['buscar'] : ''; ?>">
    <button class="btn btn-sm btn-rounded btn-outline-info" type="submit">Generar Informe</button>
</form>


<table class="table table-bordered table-hover table-info table-responsive">
    <thead>
        <tr>
            <th>Título</th>
            <th>Descripción</th>
            <th>Autor</th>
            <th>Tutor</th>
            <th>Gestión</th>
            <th>Carrera</th>
            <th>Modalidad</th>
            <th>Tipo de Proyecto</th>
            <th>Instancias</th>
            <th>Fecha de Entrega</th>
            <th>Acciones </th>
        </tr>
    </thead>

    <?php
    include("partir/conexion.php");

    $selectQuery = "SELECT pd.*, pd.titulo as titulo,l.nombre_lice as liceN, e.nombreCompleto AS estudiante, c.nombre_carrera as carrera, m.nombreM as modalidad, t.proyectoEs, ei.id, ei.instancia
        FROM proyectos_defensa pd
        INNER JOIN estudiantes e ON pd.estudiantes_id = e.id
        INNER JOIN carrrera c ON pd.carrrera_id = c.id
        INNER JOIN modalidad m ON pd.modalidad_id = m.id
        INNER JOIN tipo_proyecto t ON pd.proyectoes_id = t.id
        INNER JOIN licenciados l ON pd.licenciados_id  = l.id
        INNER JOIN etapas_instancia ei ON pd.etapas_instancia_id = ei.id";


        if(isset($_GET['buscar']) && !empty($_GET['buscar']) && isset($_GET['filtro']) && !empty($_GET['filtro'])) {
            $filtro = $_GET['filtro'];
            $buscar = $_GET['buscar'];

            switch($filtro) {
                case 'carrera':
                    $selectQuery .= " AND c.nombre_carrera LIKE '%$buscar%'";
                    break;
               
                case 'estudiante':
                    $selectQuery .= " AND e.nombreCompleto LIKE '%$buscar%'";
                    break;
           
                case 'modalidad':
                    $selectQuery .= " AND m.nombreM LIKE '%$buscar%'";

                    break;

                case 'liceN':
                    $selectQuery .= " AND l.nombre_lice LIKE '%$buscar%'";
                    break;
                case 'titulo':
                    $selectQuery .= " AND pd.titulo LIKE '%$buscar%'";
                    break;
                case 'instancia':
                    $selectQuery .= " AND ei.instancia LIKE '%$buscar%'";
                    break;
}
    }


    $result = mysqli_query($con, $selectQuery);
    while ($row = mysqli_fetch_assoc($result)) {
    ?>
        <tr id="fila-<?= $row['id_pro'] ?>">
            <td><?= $row['titulo'] ?></td>

            <td>
                <?php echo strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion']; ?>
                <?php if (strlen($row['descripcion']) > 100) { ?>
                    <a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="<?= htmlspecialchars($row['descripcion']) ?>">Ver Más</a>
                <?php } ?>
            </td>

            <td><?= $row['estudiante'] ?></td>
            <td><?= $row['liceN'] ?></td>
            <td><?= $row['gestion'] ?></td>
            <td><?= $row['carrera'] ?></td>
            <td><?= $row['modalidad'] ?></td>
            <td><?= $row['proyectoEs'] ?></td>

            <td>            
            <select name="etapas_instancia_id" class="form-control" required>
                <?php
                include("admRepo/partir/conexion.php");
                $cons = "select * from etapas_instancia";
                $res = mysqli_query($con, $cons);
                while ($reg = mysqli_fetch_array($res)) {
                    $selected = ($reg['id'] == $row['etapas_instancia_id']) ? 'selected' : '';
                ?>
                    <option value="<?php echo $reg['id']; ?>" <?php echo $selected; ?>>
                        <?php echo $reg['instancia']; ?>
                    </option>
                <?php
                }
                ?>
            </select><br>
            
            <!-- Añadir el botón para cambiar instancia -->
            <a class="btn btn-sm btn-rounded btn-outline-info" type="button" onclick="cambiarInstancia(<?= $row['id_pro'] ?>, <?= $row['etapas_instancia_id'] ?>)">Cambiar Instancia</a><br><br>

            <?php
            // Añadir el código para mostrar el botón de eliminación si la instancia es "Defensa"
            if ($row['instancia'] === 'Defensa') {
            ?>
                <a class="btn btn-sm btn-rounded btn-outline-info" type="button" onclick="eliminarRegistroDefensa(<?= $row['estudiantes_id']; ?>, <?= $row['id_pro']; ?>)">Enviar</a>
            <?php
            }
            ?>
            <?php
            // Añadir el código para mostrar el botón de eliminación si la instancia es "Defensa"
            if ($row['instancia'] === 'Repositorio') {
            ?>
                <a class="btn btn-sm btn-rounded btn-outline-info" type="button" onclick="enviarAProyectoRepositorio(<?= $row['id_pro']; ?>)">Enviar a Repositorio</a>
            <?php
            }
            ?>
        </td>

            <td><?= $row['fecha_entrega'] ?></td>

            <td>
                <a href="archivo_estudiante.php?estudiante=<?= $row['estudiante'] ?> " class="btn btn-sm btn-rounded btn-outline-info" onclick="return ">Ver Archivos</a>
                <a href="proyectoEliminar.php?cod=<?= $row['id_pro'] ?> " class="btn btn-sm btn-rounded btn-outline-info" onclick="return confirm('Esta seguro que quiere eliminar este registro?')">eliminar</a>
                <a href="usuarioModificar.php?cod=<?= $row['id_pro'] ?>" class="btn btn-sm btn-rounded btn-outline-info">MODIFICAR </a>
            </td>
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
    window.location.href = 'proyectoLista.php';
}
    </script>

    <script>
        // cambia la instancia de los proyectos echos
function cambiarInstancia(id_Pro, id_instancia_actual) {
    var nuevoSelect = document.querySelector("#fila-" + id_Pro + " select");
    var nuevaInstancia = nuevoSelect.value;

    // Realizando la solicitud 
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            // Parsear la respuesta JSON
            var response = JSON.parse(this.responseText);
            
            // Actualizar solo el contenido del select
            nuevoSelect.innerHTML = response.options;

            // Mostrar respuesta en la consola
            console.log(response);
            location.reload();

            // Continuar con cualquier otra lógica que necesites
        }
    };
    
    // Modificar la URL para incluir el id_pro
    xhttp.open("GET", "proyectoInstanciaCambiar.php?id=" + id_Pro + "&instancia=" + nuevaInstancia, true);
    xhttp.send();
}

// eliminacionDefensa

function eliminarRegistroDefensa(estudianteId, idProyecto) {
    // Obtener el nombre completo del estudiante
    var estudiante = obtenerNombreEstudiante(estudianteId);

    // Confirmar la eliminación con el usuario
    var confirmacion = confirm("¿Desea Actualizar el registro del estudiante " + estudiante + " que ha seleccionado 'Defensa'?");

    if (confirmacion) {
        // Realizando la solicitud para eliminar el registro
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                // Parsear la respuesta JSON si es necesario
                var response = JSON.parse(this.responseText);

                // Mostrar respuesta en la consola si es necesario
                console.log(response);

                // Puedes recargar la página o realizar otras acciones según sea necesario
                location.reload();
            }
        };
        // Modificar la URL para incluir el estudiante_id y el id_pro
        xhttp.open("GET", "proyectoCambiarDefensa.php?estudiante_id=" + estudianteId + "&id_pro=" + idProyecto, true);
        xhttp.send();
    }
}

function obtenerNombreEstudiante(estudianteId) {
    // Realizar una solicitud AJAX para obtener el nombre completo del estudiante
    // Puedes adaptar este código según la estructura de tu base de datos y la lógica de obtención de datos
    var nombreCompleto = ""; // Aquí debes obtener el nombre completo del estudiante

    return nombreCompleto;
}

</script>

<script>
    // envia los datos para el repositorio
function enviarAProyectoRepositorio(idProyecto) {
    // Confirmar la acción con el usuario
    var confirmacion = confirm("¿Desea enviar este proyecto al 'REPOSITORIO'?");

    if (confirmacion) {
        // Realizar la solicitud para enviar a la tabla proyecto_repositorio
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                // Parsear la respuesta JSON si es necesario
                var response = JSON.parse(this.responseText);

                // Mostrar respuesta en la consola si es necesario
                console.log(response);

                // Puedes recargar la página o realizar otras acciones según sea necesario
                location.reload();
            }
        };

        // Modificar la URL para incluir el id_pro
        xhttp.open("GET", "proyectoRepositorio2023.php?id_pro=" + idProyecto, true);
        xhttp.send();
    }
}
</script>







<script>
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