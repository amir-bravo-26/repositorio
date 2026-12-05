<?php

include("partir/check.php");
include("partir/conexion.php");
include("partir/arriba.php");
?>
               
<div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="text-secondary card-title"> <u>LISTA DE ADMINISTRATIVOS </u>
         &nbsp &nbsp &nbsp &nbsp
     </h1>   <br><br> 
        <a href="usuariosAdmi.php" class=" btn  btn-rounded btn-outline-success "> Usuarios Administrativos</a>
    <a href="admRegistrar.php?menu=3" class=" btn  btn-rounded btn-outline-warning "> Agregar Administrativo</a></h1>
    </div>
    <!--
        para sacar mas rapido tables
    table>tr*2>td*6-->

    <table class="table table-bordered table-hover table-success " >
        <tr>
      
            <td><center><h4>CARGO </center></td> 
            <td><center><h4>NOMBRE </center></td> 
            <td><center><h4>CARNET</center></td>
            <td><center><h4>CORREO </center></td> 
            
            <!-- <td><center><h4>PRECIO UNITARIO</center></td>
            <td><center><h4>FOTOS</center></td> -->
            <td><center><h4>Acciones</center></td>
            <!-- <td><center><h4>Ver producto</center></td> -->
        </tr>
        <?php
        $consulta="SELECT a.id,a.nombreCompleto,a.carnet,a.correo,c.nombre as nombrec
        FROM administrativos a
        INNER JOIN cargo c ON a.cargo_id=c.id
        LEFT JOIN usuario u ON a.id = u.id
        WHERE c.nombre = 'Directora' OR c.nombre = 'Secretario'
        ";
        $resultado=mysqli_query($con, $consulta); //consulta y me devuelve una matriz de datos
        while($dato=mysqli_fetch_array($resultado)) {
        ?>
        <tr>
            
            <td><?=$dato['nombrec']?></td>
            <td><?=$dato['nombreCompleto']?></td>
            <td><?=$dato['carnet']?></td>
            <td><center><?=$dato['correo']?></center></td>
            <!-- <td><?=$dato['pu']?></td> -->
            <!-- <th><img class="img-thumbnail" src="storage_productos/<?=$dato['id']?>.png" width="200" height="200" ></th> -->

   
            <td>
                
        <a href="admEditar.php?id=<?=$dato['id']?>"  
        class="btn btn-sm btn-rounded btn-outline-secondary">editar &nbsp</a>
        <a href="admEliminar.php?id=<?=$dato['id']?>" 
        onclick="return confirm('esta seguro de borrar este registro')"
        class="btn btn-sm btn-rounded btn-outline-primary">eliminar</a>
            </td>
            <!-- <td>
        <a href="productosver.php?id=<?=$dato['id']?>" 
        class="btn btn-sm btn-rounded btn-outline-info">Ver Producto</a>
            </td> -->

           
        </tr>
        <?php
        }
        ?>
    </table>
    <br>
<?php
include("partir/abajo.php");
?>