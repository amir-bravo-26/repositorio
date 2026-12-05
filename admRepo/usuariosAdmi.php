<?php
include("partir/check.php");
include("partir/arriba.php");

?>


<h1>LISTADO USUARIOS</h1>
<a href="admLista.php" class="btn btn-sm btn-rounded btn-outline-info">Lista Administrativos</a> <br><br>


<table class="table table-bordered table-hover table-info ">
    <thead>
        <tr >
            <th>Tipo de Postulante</th>
            <th>Nombre Completo</th>

            <th>Usuario</th>
            <th>Estados</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <?php
        include("partir/conexion.php");
        // $consulta = "SELECT * FROM usuario " ;

        $consulta="SELECT u.id,u.nombre,u.usuario,u.estado,c.nombre as nombreC
        FROM usuario u 
        INNER JOIN cargo c ON u.cargo_id=c.id
        WHERE c.nombre = 'Directora' OR c.nombre = 'Secretario'
        ";

$resultado = mysqli_query($con, $consulta);
        while ($tupla = mysqli_fetch_array($resultado)) {
        ?>
    <tbody>
        <tr>
            <td><?= $tupla['nombreC'] ?></td>
            <td><?= $tupla['nombre']?></td>
            <td><?= $tupla['usuario'] ?></td>
            <td>


        </td>
            

            <td>
                 <!-- <a href="usuarioModificar.php?cod=<?= $tupla['id'] ?>"
                    class="btn btn-sm btn-rounded btn-outline-info">MODIFICAR </a> -->
    <a href="estudiantesEliminar2.php?cod=<?= $tupla['id'] ?>"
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
            fetch('usuarioActivar.php', {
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