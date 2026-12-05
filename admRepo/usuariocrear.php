<?php
include("partir/check.php");
include("partir/arriba.php");
?>
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="text-danger card-title">&nbsp &nbsp &nbsp &nbsp <u>REGISTRAR NUEVO USUARIO</u></h1>
</div>

<form action="usuariograbar.php" method="post">
<h5 class="text-primary card-title"><b>CARGO:</b></h5>
    <select name="cargo_id" id="cargo_id" class="form-control">
    <?php
        include("partir/conexion.php");
        $cons = "select * from cargo";
        $res = mysqli_query($con, $cons);
        while ($reg = mysqli_fetch_array($res)) {
        ?>
        <option value="<?php echo $reg['id']; ?>">
        <?php echo $reg['nombre']; ?>
            </option>
        <?php
        }
        ?>
    </select><br>
    <label for=""> nombre y apellido  </label>
    <input type="text" name="nombreAp" id="nombreAp"><br>
    <label for="">carnet</label>
    <input type="text" name="carnet" id="carnet" onchange="autocompletarUsuarioContraseña()"><br>
    <label for="">usuario</label>
    <input type="text" name="usuario" id="usuario" ><br>
    <label for="">contraseña</label>
    <input type="password" name="contraseña" id="contraseña"><br>

    <input type="submit" value="registrar usuario">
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