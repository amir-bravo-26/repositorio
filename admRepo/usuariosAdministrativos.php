<?php
include("partir/arriba.php");
?>


    <h1>LISTADO USUARIOS ADMINISTRATIVOS ACTIVOS</h1>
    <a href="usuariocrear.php" class="btn btn-sm btn-rounded btn-outline-info">Añadir usuario</a> <br><br>
    <table class="table table-bordered table-hover table-info ">
        <thead>
            <tr>
                <th>ID </th>
                <th>CARGO</th>
                <th>NOMBRE</th>
                <th>CARNET</th>
                <th>USUARIO</th>
                <th>ESTADO</th>
            </tr>
        </thead>
        <?php
        include("partir/conexion.php");
        // $consulta = "SELECT * FROM usuarios WHERE estado = 'Activo' ";

        $consulta="SELECT u.id,u.nombreAp,u.carnet,u.usuario,u.estado,c.cargo 
        FROM usuarios u INNER JOIN cargo c ON u.cargo_id=c.id where  estado = 'Activo' and cargo = 'Administracion'";
       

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
                    <td><a href="usuariodesactivar.php?cod=<?= $tupla['id'] ?> " class="btn btn-sm btn-rounded btn-outline-info" onclick="return confirm('Esta seguro que quiere desactivar este registro?')">DESACTIVAR</a>
                    <a href="usuarioModificar.php?cod=<?= $tupla['id'] ?>" class="btn btn-sm btn-rounded btn-outline-info">MODIFICAR </a></td>
                </tr>
            </tbody>
        <?php
        }
        ?>


    </table>
    <br><br>
    <a href="usuarioinactivoEstudiante.php" class="btn btn-sm btn-rounded btn-outline-info"> LISTA DE INACTIVOS</a>
    <?php
include("partir/abajo.php");
?>