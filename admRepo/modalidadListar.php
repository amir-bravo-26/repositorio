<?php
include("partir/check.php");
include("partir/conexion.php");
include("partir/arriba.php");
?>


               
<div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="text-secondary card-title"> <u>Lista de Modalidades</u> &nbsp &nbsp &nbsp &nbsp
        <br><br><br>
    <a href="modalidadRegistrar.php?menu=100" class=" btn  btn-rounded btn-outline-warning ">
    Agregar una Nueva Modalidad</a></h1>
    </div>


    <!--
        para sacar mas rapido tables
    table>tr*2>td*6-->

    <table class="table table-bordered table-hover table-warning " >
        <tr>
            <!-- <td><center><h4>ID </center></td>  -->
            <td><center><h4>MODALIDAD</center></td>
            <td><center><h4>ACCIONES</center></td>
       
        </tr>

        <?php
        $consulta="SELECT * FROM   modalidad";
        $resultado=mysqli_query($con,$consulta); //consulta y me devuelve una matriz de datos
        while ($dato=mysqli_fetch_array($resultado)) {
            # code...
        ?>
        <tr>
            <!-- <td><?=$dato['id']?></td> -->
            <td><?=$dato['nombreM']?></td>
   
            <td>
                
        <a href="modalidadEdit.php?id=<?=$dato['id']?>" 
        class="btn btn-sm btn-rounded btn-outline-secondary">EDITAR</a>
        <a href="modalidadEliminar.php?id=<?=$dato['id']?>" 
        onclick="return confirm('esta seguro de borrar este registro')"
        class="btn btn-sm btn-rounded btn-outline-primary">ELIMINAR</a>

            </td>

        </tr>
        <?php
        }
        ?>
    </table>
    <br>
<?php
include("partir/abajo.php");
?>



