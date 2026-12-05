<?php
include("partir/check.php");
include("partir/conexion.php");
include("partir/arriba.php");
?>
    <h1>LISTADO DE TIPO DE ESTUDIANTES</h1> 
    <br>
    <a href="cargoRegistrar.php" class="btn btn-sm btn-rounded btn-outline-info">Registrar Cargo</a>
    <a href="cargoLista.php" class="btn btn-sm btn-rounded btn-outline-info">Lista Cargo Administrativo</a> <br>
<br>
    <table  class="table table-bordered table-hover table-info ">
        <thead>
            <tr>
                <th>TIPO POSTULANTE</th>
                <th>ACCIONES</th>
            </tr>
        </thead>
        <?php
        $consulta = "SELECT * FROM cargo
        WHERE nombre = 'Estudiante' OR nombre = 'Egresado'";

        $resultado = mysqli_query($con, $consulta);
        while ($tupla = mysqli_fetch_array($resultado)) {
        ?>
            <tbody>
                <tr>
                    <td><?= $tupla['nombre'] ?></td>
                    
                    <td>
                
                <a href="cargoModificar.php?cod=<?= $tupla['id'] ?>"
                    class="btn btn-sm btn-rounded btn-outline-info">MODIFICAR </a>
                <a href="cargoEliminar.php?cod=<?= $tupla['id'] ?> " class="btn btn-sm btn-rounded btn-outline-info"
                    onclick="return confirm('Esta seguro que quiere eliminar este registro?')">eliminar</a>
            </td>
                </tr>
            </tbody>
        <?php
        }
        ?>
    </table>
    <br><br>
    <?php
include("partir/abajo.php");
?>