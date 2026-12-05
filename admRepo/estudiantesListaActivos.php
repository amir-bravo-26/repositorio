<?php
include("partir/check.php");
include("partir/arriba.php");

?>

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

        .fila-estudiante .estado-switch:not(:checked) {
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
<div class="">
    <h2 class="card-title"> LISTA DE ESTUDIANTES 
        <!-- <a href="usuarioregistrar.php" type="button" class="btn btn-outline-success btn-icon-text">
            <i class="mdi mdi-table-column-plus-before"></i>                                                    
            Agregar usuario
        </a> -->
    </h2>
            <!-- para buscar  -->
    <div class="table-responsive">    
        <div>
            <form method="GET" action="">
                <div class="input-group mb-3">
                    <select name="filtro" class="form-control col-lg-2" >
                        <option value="nombre">Área de Especialización</option>
                        <option value="nombreEstudiante">Nombre y Apellido</option>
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
    <a href="reporte/estudianteReporte.php" target="_blank" class="btn btn-sm btn-outline-info"> Generar el Reporte</a><br><br>
<!-- tabla de contenido -->
    <table class="table table-bordered table-hover table-info table-responsive">
        <thead>
            <tr>
                <th>ID</th>
                <th>Área de Especialización</th>
                <th>NOMBRE COMPLETO</th>               
                <th>CARNET</th>
                <th>CELULAR</th>
                <th>AÑO DE EGRESO</th>
                <th>CORREO ELECTRONICO</th>          
                <th>ESTADO</th>    
                <th>ACCIONES</th>
            </tr>
        </thead>
        <!-- resultado busqueda -->
        <?php
        include("partir/conexion.php");

        $consulta = "SELECT e.*, ca.nombre as nombre,
                            CONCAT(e.nombreCompleto) AS nombreEstudiante
                     FROM estudiantes e
                     INNER JOIN cargo ca ON e.cargo_id = ca.id
                     ";

        if(isset($_GET['buscar']) && !empty($_GET['buscar']) && isset($_GET['filtro']) && !empty($_GET['filtro'])) {
            $filtro = $_GET['filtro'];
            $buscar = $_GET['buscar'];

            switch($filtro) {
                case 'nombre':
                    $consulta .= " AND ca.nombre LIKE '%$buscar%'";
                    break;
               
                case 'nombreEstudiante':
                    $consulta .= " AND CONCAT(e.nombreCompleto) LIKE '%$buscar%'";
                    break;
           
                // case 'estado':
                //     $consulta .= " AND e.estado LIKE '%$buscar%'";
                //     break;
            }
        }

        $resultado = mysqli_query($con, $consulta);
        while ($tupla = mysqli_fetch_array($resultado)) {
        ?>
        <tbody>
            <tr class="fila-estudiante ">
                <td><?= $tupla['id'] ?></td>
                <td><?= $tupla['nombre'] ?></td>
                <td><?= $tupla['nombreEstudiante'] ?></td>
                <td><?= $tupla['carnet'] . ' ' . $tupla['extencion'] ?></td>
                <td><?= $tupla['celular'] ?></td>
                <td><?= $tupla['año_egreso'] ?></td>
                <td><?= $tupla['correo'] ?></td>
                <td>
                <label class="switch">
            <!-- Utiliza la clase 'estado-switch' y el atributo 'data-id' para manejar el estado del interruptor -->
            <input type="checkbox" class="estado-switch" data-id="<?= $tupla['id'] ?>" <?= $tupla['estado'] ? 'checked' : '' ?>>
            <span class="slider"></span><br><br><br>
            <span class="mensaje-estado"></span>
        </label>

        </td>
               <td>
                    <a href="estudiantesmodificar.php?id=<?= $tupla['id'] ?>" class="btn btn-sm btn-rounded btn-outline-info" onclick="return confirm('Desea editar este registro?')">MODIFICAR</a>
                    <a href="estudiantesEliminar.php?id=<?= $tupla['id'] ?>" class="btn btn-sm btn-rounded btn-outline-info" onclick="return confirm('Desea eliminar este registro?')">eliminar</a>
                </td>
            </tr>
        </tbody>
        <?php
        }
        ?>
    </table>
</div><br>

<?php
include("partir/abajo.php");
?>
</div>

<script>
function limpiarBusqueda() {
    // Restablecer los valores de los campos de filtro y búsqueda
    document.querySelector('select[name="filtro"]').value = '';
    document.querySelector('input[name="buscar"]').value = '';

    // Redireccionar a la página sin parámetros de búsqueda
    window.location.href = 'estudiantesListaActivos.php';
}

</script>

<!-- para cambiar los estados del estudiante -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const switches = document.querySelectorAll('.estado-switch');

    switches.forEach(switchElement => {
        switchElement.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const estado = this.checked ? 1 : 0;
            const fila = this.closest('.fila-estudiante'); // Obtener la fila más cercana
            const mensajeEstado = fila.querySelector('.mensaje-estado'); // Obtener el elemento para el mensaje

            // Almacenar el estado en el almacenamiento local
            localStorage.setItem(`estado-${id}`, estado);

            // Enviar solicitud AJAX al servidor para actualizar el estado
            fetch('estudiantesactivar.php', {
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
            const fila = switchElement.closest('.fila-estudiante');
            const mensajeEstado = fila.querySelector('.mensaje-estado'); // Obtener el elemento para el mensaje
            if (estadoGuardado === '0') {
                fila.classList.add('desactivado');
                mensajeEstado.textContent = 'Desactivado'; // Mostrar el mensaje
            }
        }
    });
});

</script>