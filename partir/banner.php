
<style>
  .blue-highlight {
  background-color: #008082; /* Color de fondo azul */
  color: #aaa; /* Color del texto blanco */
  padding: 2px; /* Añade un espacio alrededor del texto */
  display: inline-block; /* Hace que el fondo azul se ajuste al texto */
}

</style>

<div class="main-banner">
    <div class="container">
      <div class="row">
      <div class="col-lg-12">
  <div class="top-text header-text">
    <h6></h6>
    <h2 class="blue-highlight">Bienvenido al Repositorio, Instituto Técnico Comercial Superior de la Nación "Tte. Armando de Palacios"</h2>
  </div>
</div>


        

        <!-- <div class="col-lg-12">
               <form id="search-form" name="gs" method="get" role="search" action="" style="color: black; background-color: lightblue; position: relative;">
        <div class="row">
          <div class="col-lg-3 align-self-center">
            <fieldset>
              <select name="carrrera_id" class="form-select" aria-label="Area" id="chooseCategory" onchange="this.form.click()">
              <option selected>CARRERAS</option>    
              <?php
            include("admRepo/partir/conexion.php");
            $cons = "select * from carrrera";
            $res = mysqli_query($con, $cons);
            while ($reg = mysqli_fetch_array($res)) {
            ?>   
                 
            <option value="<?php echo $reg['id']; ?>">
            <?php echo $reg['nombre_carrera']; ?>
                </option>
            <?php
            }
            ?>                   
              </select>
            </fieldset>
          </div>

          <div class="col-lg-3 align-self-center">
            <fieldset>
              <input type="address" name="query" class="searchText" placeholder="que estas buscando" autocomplete="on" >
            </fieldset>
          </div>
          <div class="col-lg-3 align-self-center">
            <fieldset>
              <select name="modalidad_id" class="form-select" aria-label="Default select example" id="chooseCategory" onchange="this.form.click()">
                <option selected>MODALIDAD</option>
                <?php
            include("admRepo/partir/conexion.php");
            $cons = "select * from modalidad";
            $res = mysqli_query($con, $cons);
            while ($reg = mysqli_fetch_array($res)) {
            ?>
            
            <option value="<?php echo $reg['id']; ?>">
            <?php echo $reg['nombreM']; ?>
                </option>
            <?php
            }
            ?> 
              </select>
            </fieldset>
          </div>
          <div class="col-lg-3">
            <fieldset>
              <button class="main-button"><i class="fa fa-search"></i> BUSCAR</button>
            </fieldset>
          </div>
        </div>
      </form>
        </div>
         -->









        <!-- <div class="col-lg-10 offset-lg-1">
          <ul class="categories">
            <li><a href="category.html"><span class="icon"><img src="assets/images/search-icon-01.png" alt="Home"></span> Apartments</a></li>
            <li><a href="listing.html"><span class="icon"><img src="assets/images/search-icon-02.png" alt="Food"></span> Food &amp; Life</a></li>
            <li><a href="#"><span class="icon"><img src="assets/images/search-icon-03.png" alt="Vehicle"></span> Cars</a></li>
            <li><a href="#"><span class="icon"><img src="assets/images/search-icon-04.png" alt="Shopping"></span> Shopping</a></li>
            <li><a href="#"><span class="icon"><img src="assets/images/search-icon-05.png" alt="Travel"></span> Traveling</a></li>
          </ul>
        </div> -->
      </div>
    </div>
  </div>