<?php
include("partir/arriba.php");
?>


    <h1>LISTA DE USUARIOS ADMINISTRATIVOS INACTIVOS</h1>
    <table class="table table-bordered table-hover table-info ">
        <thead>
            <tr>
            <th>ID</th>
            <th>cargo</th>
                <th>nombre</th>
                <th>carnet</th>
                <th>usuario</th>
                <th>estado</th>
                <th>ACCIONES</th>
            </tr>
        </thead>
        <?php
        include("partir/conexion.php");
        // $consulta = "SELECT * FROM usuarios WHERE estado = 'Inactivo' ";

        $consulta="SELECT u.id,u.nombreAp,u.carnet,u.usuario,u.estado,c.cargo 
        FROM usuarios u INNER JOIN cargo c ON u.cargo_id=c.id where estado = 'Inactivo' and cargo= 'Administracion'";

        $resultado = mysqli_query($con, $consulta);
        while ($tupla = mysqli_fetch_array($resultado)) {
        ?>
            <tbody>
                <tr>
                <td><?= $tupla['id'] ?></td>
                <td><?= $tupla['cargo'] ?></td>
                    <td><?= $tupla['nombreAp'] ?></td>
                    <td><?= $tupla['carnet'] ?></td>
                    <td><?= $tupla['usuario'] ?></td>
                    <td><?= $tupla['estado'] ?></td>
                    <td>
                    <a href="usuarioactivar.php?cod=<?=$tupla['id'] ?>"><button>ACTIVAR</button></a> 
                    <a href="eliminar.php?cod=<?=$tupla['id'] ?>"><button>ELIMINAR</button></a>
                </td>
                </tr>
            </tbody>
        <?php
        }
        ?>
    </table> <br><br>
    
    <a href="usuariosAdministrativos.php" class="btn btn-sm btn-rounded btn-outline-info"> LISTA DE ADMINISTRATIVOS ACTIVOS</a>


    <?php
include("partir/abajo.php");
?>