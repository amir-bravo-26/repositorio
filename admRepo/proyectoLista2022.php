<?php
include("partir/check.php");

include("partir/arriba.php");
?>
<h1>Lista de Proyectos en el Repositorio Anteriores a 2022</h1>

<style>
       /* Estilos para el interruptor personalizado */
        

    .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            -webkit-transition: .4s;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            -webkit-transition: .4s;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #2196F3;
        }

        input:focus + .slider {
            box-shadow: 0 0 1px #2196F3;
        }

        input:checked + .slider:before {
            -webkit-transform: translateX(26px);
            -ms-transform: translateX(26px);
            transform: translateX(26px);
        }

        /* Estilos para el interruptor de modo oscuro */
        .form-check-input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .form-check-label {
            position: relative;
            padding-left: 40px; /* Espacio para el interruptor */
            cursor: pointer;
            display: inline-block;
            font-size: 16px;
        }

        .fila-proyectoRepositorio .estado-switch:not(:checked) {
            content: '\1F311'; /* Símbolo Unicode para la luna (puedes cambiarlo) */
            color: #fff;
            background-color: #000; /* Color de fondo del modo oscuro */
            border-radius: 50%;
            padding: 6px;
            position: absolute;
            top: 50%;
            left: 0;
            transform: translateY(-50%);/* Cambia el color de fondo cuando está apagado */
        }

        /* Estilos para las filas activadas */
.activado {
    background-color: #c8e6c9; /* Cambiar el color de fondo a verde claro (#c8e6c9) para las filas activadas */
    color: #000000; /* Cambiar el color del texto a negro (#000000) para que sea legible en el fondo verde claro */
}

/* Estilos para las filas desactivadas */
.desactivado {
    background-color: #ffcccc; /* Cambiar el color de fondo a rojo claro (#ffcccc) para las filas desactivadas */
    color: #000000; /* Cambiar el color del texto a negro (#000000) para que sea legible en el fondo rojo claro */
}

    </style>

    <!-- buscardor  -->

    <div class="table-responsive">    
        <div>
            <form method="GET" action="">
                <div class="input-group mb-3">
                    <select name="filtro" class="form-control col-lg-2" >
                    <option value="autor">Nombre Estudiante</option>
                        <option value="nombre_carrera">Carrera</option>                        
                        <option value="nombreM">Modalidad</option>
                        <option value="tutor">Tutor</option>
                        <option value="titulo">Titulo Proyecto</option>
                        <option value="estado">Estado</option>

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

    <form method="POST" action="reporte/ReportesRepositorio/formularioProyecto2022.php" target="_blank">
    <input type="hidden" name="filtro" value="<?php echo isset($_GET['filtro']) ? $_GET['filtro'] : ''; ?>">
    <input type="hidden" name="buscar" value="<?php echo isset($_GET['buscar']) ? $_GET['buscar'] : ''; ?>">
    <button class="btn btn-sm btn-rounded btn-outline-info" type="submit">Generar Informe</button>
</form>

<table class="table table-bordered table-hover table-info table-responsive">
    <thead>
        <tr>
            <th>Título</th>
            <th>Autor</th>
            <th>Tutor</th>
            <th>Descripción</th>
            <th>Gestión</th>
            <th>Carrera</th>
            <th>Modalidad</th>
            <th>Estado</th>
            <th>Fecha Publicacion</th>
            <th>Archivo PDF</th>
        </tr>
    </thead>
   
    <?php
    include("partir/conexion.php");
    $sql = "SELECT pd.*, c.nombre_carrera , m.nombreM 
    FROM pro_repositorio22 pd
     JOIN carrrera c ON pd.carrrera_id = c.id
     JOIN modalidad m ON pd.modalidad_id = m.id"; 
 if(isset($_GET['buscar']) && !empty($_GET['buscar']) && isset($_GET['filtro']) && !empty($_GET['filtro'])) {
    $filtro = $_GET['filtro'];
    $buscar = $_GET['buscar'];

    switch($filtro) {
        case 'nombre_carrera':
            $sql .= " AND c.nombre_carrera LIKE '%$buscar%'";
            break;
       
        case 'autor':
            $sql .= " AND pd.autor LIKE '%$buscar%'";
            break;
   
        case 'nombreM':
            $sql .= " AND m.nombreM LIKE '%$buscar%'";

            break;

        case 'tutor':
            $sql .= " AND pd.tutor LIKE '%$buscar%'";
            break;
        case 'titulo':
            $sql .= " AND pd.titulo LIKE '%$buscar%'";
            break;
        case 'estado':
            $sql .= " AND pd.estado LIKE '%$buscar%'";
            break;
}
}
    $resultado =mysqli_query($con, $sql);
        while ($row = mysqli_fetch_array($resultado)) {
           ?>
        <tr id="fila-<?= $row['id'] ?>" class="fila-proyectoRepositorio" >
            <td><?= $row['titulo'] ?></td>
            <td><?= $row['autor'] ?></td>
            <td><?= $row['tutor'] ?></td>
            <td>
                <?php echo strlen($row['descripcion']) > 100 ? substr($row['descripcion'], 0, 100) . '...' : $row['descripcion']; ?>
                <?php if (strlen($row['descripcion']) > 100) { ?>
                    <a href="#" class="ver-mas" data-toggle="modal" data-target="#myModal" data-descripcion="<?= htmlspecialchars($row['descripcion']) ?>">Ver Más</a>
                <?php } ?>
            </td>

            
            <td><?= $row['gestion'] ?></td>
            <td><?= $row['nombre_carrera'] ?></td>
            <td><?= $row['nombreM'] ?></td>
            
            <td>
            <label class="switch">
            <!-- Utiliza la clase 'estado-switch' y el atributo 'data-id' para manejar el estado del interruptor -->
            <input type="checkbox" class="estado-switch" data-id="<?= $row['id'] ?>" <?= $row['estado'] ? 'checked' : '' ?>>
            <span class="slider"></span><br><br><br>
            <span class="mensaje-estado"></span>
        </label>
            </td>

            <td><?= $row['fecha_publicacion'] ?></td>

            <td>

            <?php
            
           
            $rutaArchivo = $row['ruta'] . $row['id'] . ".pdf";
            echo '<a href="' . $rutaArchivo . '" target="_blank" class="btn btn-primary">Descargar archivo</a>';
            echo '<a href="' . $rutaArchivo . '" target="_blank"><i class="fa fa-eye"></i> Ruta del archivo en PDF</a>';
           ?>
            </td>
        </tr>
<?php
        }
  
    ?>

</table>

    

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
    window.location.href = 'proyectoLista2022.php';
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
<!-- para cambiar el estado  -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const switches = document.querySelectorAll('.estado-switch');

    switches.forEach(switchElement => {
        switchElement.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const estado = this.checked ? 1 : 0;
            const fila = this.closest('.fila-proyectoRepositorio'); // Obtener la fila más cercana
            const mensajeEstado = fila.querySelector('.mensaje-estado'); // Obtener el elemento para el mensaje

            // Almacenar el estado en el almacenamiento local
            localStorage.setItem(`estado-${id}`, estado);

            // Enviar solicitud AJAX al servidor para actualizar el estado
            fetch('proyectoRepoactivar2022.php', {
                method: 'POST',
                body: JSON.stringify({ id: id, estado: estado }),
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                // Actualizar el estado visualmente según la respuesta del servidor
                if (data.success) {
                    // Cambiar el color de fondo de la fila a rojo cuando se desactiva
                    if (estado === 0) {
                        fila.classList.add('desactivado');
                        mensajeEstado.textContent = 'Desactivado'; // Mostrar el mensaje
                    } else {
                        fila.classList.remove('desactivado'); // Remover la clase 'desactivado' cuando se activa
                        mensajeEstado.textContent = 'Activado'; // Mostrar el mensaje
                    }
                    // En caso de éxito, puedes manejar la respuesta aquí
                    console.log(`Estado actualizado a ${data.estado}`);
                } else {
                    // En caso de error, puedes manejar el error aquí
                    console.error(data.message);
                }
            })
            .catch(error => {
                console.error(error);
            });
        });

        // Obtener el estado del almacenamiento local y aplicarlo al interruptor
        const id = switchElement.getAttribute('data-id');
        const estadoGuardado = localStorage.getItem(`estado-${id}`);
        if (estadoGuardado !== null) {
            switchElement.checked = estadoGuardado === '1';

            // Cambiar el color de fondo de la fila a rojo si el interruptor está desactivado
            const fila = switchElement.closest('.fila-proyectoRepositorio');
            const mensajeEstado = fila.querySelector('.mensaje-estado'); // Obtener el elemento para el mensaje
            if (estadoGuardado === '0') {
                fila.classList.add('desactivado');
                mensajeEstado.textContent = 'Desactivado'; // Mostrar el mensaje
            }
        }
    });
});

</script>

<?php
// Cierra la conexión a la base de datos
mysqli_close($con);
include("partir/abajo.php");
?>







