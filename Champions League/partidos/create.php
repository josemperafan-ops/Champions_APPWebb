<?php
include("../config/session.php"); 
// incluimos la sesión para controlar acceso

include("../db.php"); 
// conexión a la base de datos

include("../includes/header.php"); 
// cargamos el header del sistema

if(isset($_POST['guardar'])){
    // verificamos si se envió el formulario

    $local=$_POST['local'];
    $visitante=$_POST['visitante'];
    $gl=$_POST['goles_local'];
    $gv=$_POST['goles_visitante'];
    $fecha=$_POST['fecha'];
    // capturamos los datos del formulario

    if($local==$visitante){
        // validamos que no sean el mismo equipo

        echo "<div class='alert alert-danger'>Equipos iguales</div>";
        // mostramos error si son iguales
    }else{
        mysqli_query($conn,"INSERT INTO partidos(equipo_local,equipo_visitante,goles_local,goles_visitante,fecha)
        VALUES('$local','$visitante','$gl','$gv','$fecha')");
        // guardamos el partido en la base de datos

        echo "<div class='alert alert-success'>Guardado</div>";
        // mostramos mensaje de éxito
    }
}
?>

<h2>Nuevo Partido</h2>

<form method="POST" onsubmit="return validarFormulario()"></form>
<!-- intentamos validar el formulario con JS (aunque aquí quedó vacío) -->

<form method="POST">
<!-- formulario principal para enviar los datos -->

<select name="local" class="form-control mb-2">
<!-- selección del equipo local -->

    <option value="" disabled selected>Seleccione equipo local</option>
    <!-- opción por defecto -->

    <?php
    $r=mysqli_query($conn,"SELECT * FROM equipos");
    // consultamos los equipos

    while($e=mysqli_fetch_array($r)){
        // recorremos los equipos

        echo "<option value='{$e['id']}'>{$e['nombre']}</option>";
        // mostramos cada equipo como opción
    }
    ?>
</select>

<select name="visitante" class="form-control mb-2">
<!-- selección del equipo visitante -->

    <option value="" disabled selected>Seleccione equipo visitante</option>

    <?php
    $r=mysqli_query($conn,"SELECT * FROM equipos");
    // volvemos a consultar los equipos

    while($e=mysqli_fetch_array($r)){
        // recorremos nuevamente

        echo "<option value='{$e['id']}'>{$e['nombre']}</option>";
        // mostramos opciones
    }
    ?>
</select>

<input type="number" name="goles_local" class="form-control mb-2" 
       placeholder="Goles del equipo local">
<!-- campo para goles del local -->

<input type="number" name="goles_visitante" class="form-control mb-2" 
       placeholder="Goles del equipo visitante">
<!-- campo para goles del visitante -->

<input type="date" name="fecha" class="form-control mb-2" 
       placeholder="Fecha del partido">
<!-- campo para la fecha -->

<button name="guardar" class="btn btn-success w-100">Guardar</button>
<!-- botón para guardar el partido -->

</form>

<?php include("../includes/footer.php"); ?>
<!-- incluimos el footer -->