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


<h1>LISTA DE ESTUDIANTES</h1>
<br>
<div class="table-responsive">    
        <div>
            <form method="GET" action="">
                <div class="input-group mb-3">
                    <select name="filtro" class="form-control col-lg-2" >
                        <option value="nombreC">Tipo Postulante</option>
                        <option value="nombre">Nombre y Apellido</option>
                        <option value="carnet">Cedula Identidad</option>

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
    <form method="POST" action="reporte/ReportesRepositorio/estudianteReporte.php" target="_blank">
    <input type="hidden" name="filtro" value="<?php echo isset($_GET['filtro']) ? $_GET['filtro'] : ''; ?>">
    <input type="hidden" name="buscar" value="<?php echo isset($_GET['buscar']) ? $_GET['buscar'] : ''; ?>">
    <button class="btn btn-sm btn-rounded btn-outline-info" type="submit">Generar Informe</button>
</form>

<table class="table table-bordered table-hover table-info  table-responsive ">
    <thead>
        <tr >
            <th>Tipo de Postulante</th>
            <th>Nombre Completo</th>
            <th>Carnet De Identidad</th>
            <th>Celular</th>
            <th>Correo Electronico</th>
            <th>Usuario</th>
            <th>Estados</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <?php
        include("partir/conexion.php");
        // $consulta = "SELECT * FROM usuario " ;

        $consulta="SELECT u.id,u.nombre,u.usuario,u.estado,c.nombre as nombreC, e.carnet,e.id as id_es, e.extencion,e.celular,e.correo
        FROM usuario u 
        INNER JOIN estudiantes e ON u.estudiantes_id=e.id
        INNER JOIN cargo c ON u.cargo_id=c.id
        ";

if(isset($_GET['buscar']) && !empty($_GET['buscar']) && isset($_GET['filtro']) && !empty($_GET['filtro'])) {
    $filtro = $_GET['filtro'];
    $buscar = $_GET['buscar'];

    switch($filtro) {
        case 'nombreC':
            $consulta .= " AND c.nombre LIKE '%$buscar%'";
            break;
       
        case 'nombre':
            $consulta .= " AND u.nombre LIKE '%$buscar%'";
            break;
   
        case 'carnet':
            $consulta .= " AND e.carnet LIKE '%$buscar%'";
            break;
    }
}

        $resultado = mysqli_query($con, $consulta);
        while ($tupla = mysqli_fetch_array($resultado)) {
        ?>
    <tbody>
        <tr  id="fila-<?= $row['id'] ?>" class="fila-estudiante"   >
            <td><?= $tupla['nombreC'] ?></td>
            <td><?= $tupla['nombre']?></td>
            <td><?= $tupla['carnet'] ." ". $tupla['extencion'] ?></td>
            <td><?= $tupla['celular'] ?></td>
            <td><?= $tupla['correo'] ?></td>
            <td><?= $tupla['usuario'] ?></td>
            <td>
    <label class="switch">
        <input type="checkbox" class="estado-switch" data-id="<?= $tupla['id'] ?>" <?= $tupla['estado'] ? 'checked' : '' ?>>
        <span class="slider"></span>
    </label>
    <label class="mensaje-estado"><?= $tupla['estado'] ? 'Activado' : 'Desactivado' ?></label>
</td>

            

            <td>
                 <!-- <a href="usuarioModificar.php?cod=<?= $tupla['id'] ?>"
                    class="btn btn-sm btn-rounded btn-outline-info">MODIFICAR </a> -->
                    <a href="estudiantesEliminar2.php?cod=<?= $tupla['id_es'] ?>"
    class="btn btn-sm btn-rounded btn-outline-info" onclick="return confirm('¿Está seguro que quiere eliminar este estudiante?')">Eliminar estudiante </a>
            </td>

        </tr>
    </tbody>
    <?php
        }
        ?>
</table>

<?php
include("partir/abajo.php");
?>

<!-- limpiar la busqueda -->
<script>
function limpiarBusqueda() {
    // Restablecer los valores de los campos de filtro y búsqueda
    document.querySelector('select[name="filtro"]').value = '';
    document.querySelector('input[name="buscar"]').value = '';

    // Redireccionar a la página sin parámetros de búsqueda
    window.location.href = 'usuarios.php';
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
            const fila = this.closest('.fila-estudiante');
            const mensajeEstado = fila.querySelector('.mensaje-estado');

            fetch('usuarioActivar.php', {
                method: 'POST',
                body: JSON.stringify({ id: id, estado: estado }),
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Actualizar el estado visual después de recibir la respuesta del servidor
                    mensajeEstado.textContent = estado ? 'Activado' : 'Desactivado';
                } else {
                    // Revertir el estado visual si hay un error en el servidor
                    this.checked = !this.checked;
                    console.error(data.message);
                }
            })
            .catch(error => {
                // Revertir el estado visual si hay un error en la solicitud
                this.checked = !this.checked;
                console.error(error);
            });

            // Almacenar el estado en el almacenamiento local después de enviar la solicitud al servidor
            localStorage.setItem(`estado-${id}`, estado);
        });

        const id = switchElement.getAttribute('data-id');
        const estadoGuardado = localStorage.getItem(`estado-${id}`);
        if (estadoGuardado !== null) {
            switchElement.checked = estadoGuardado === '1';
            const fila = switchElement.closest('.fila-estudiante');
            const mensajeEstado = fila.querySelector('.mensaje-estado');
            mensajeEstado.textContent = estadoGuardado === '1' ? 'Activado' : 'Desactivado';
        }
    });
});


</script>