<?php
include("partir/check.php"); 
include("partir/arriba.php");
include("partir/conexion.php");

$id=$_GET['cod'];
//obtiene todo los datos de usuario
$consulta = "SELECT * FROM usuario WHERE id = $id";
$resultado = mysqli_query($con,$consulta);
$dato = mysqli_fetch_array($resultado);

///////////// obtiene los cargos ///////////////
$consultaC="SELECT * FROM cargo";
$resultadoC=mysqli_query($con, $consultaC);

?>

    <h1>FORMULARIO PARA MODIFICAR usuario</h1>

    <form action="usuarioActualizar.php" method="post">
        <input type="hidden" name = "id" value="<?=$dato['id']?>"><br>
        <h5 class="text-danger card-title"><b>cargo:</b></h5> 
    <select name="cargo_id" class="form-control">
            <?php while($cargo=mysqli_fetch_array($resultadoC)){ ?>
                <option value="<?=$cargo['id']?>"
                <?php if($cargo['id']==$dato['cargo_id']){ echo "selected";}?>
                ><?=$cargo['nombre']?></option>
            <?php } ?>
           </select>
           <br>
        nombre: <input type="text" name="nombre" value="<?=$dato['nombre']?>"><br>
        <!-- carnet: <input type="text" name="carnet" value="<?=$dato['carnet']?>" onchange="autocompletarUsuarioContraseña()"><br> -->
        usuario: <input type="text" name="usuario" value="<?=$dato['usuario']?>"><br>
        contraseña: <input type="text" name="contraseña" value="<?=$dato['contraseña']?>"><br>
    <button type="submit">MODIFICAR</button>
    </form>

    <!-- para completar el usuario y contraseña con carnet -->
<script>
    function autocompletarUsuarioContraseña() {
        var carnet = document.getElementById("carnet").value;
        var usuario = document.getElementById("usuario");
        var contraseña = document.getElementById("contraseña");

        // Asignar el valor del carnet al usuario y contraseña
        usuario.value = carnet;
        contraseña.value = carnet;
    }
</script>

    <?php
    include("partir/abajo.php");
    ?>
