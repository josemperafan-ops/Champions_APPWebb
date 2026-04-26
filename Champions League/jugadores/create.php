<?php
include("../config/session.php"); 
// incluimos la sesión para validar que el usuario esté logueado

include("../db.php"); 
// conexión a la base de datos

include("../includes/header.php"); 
// cargamos el encabezado (navbar, estilos, etc.)

if(isset($_POST['guardar'])){
    // verificamos si se envió el formulario

    $nombre=$_POST['nombre'];
    $posicion=$_POST['posicion'];
    $numero=$_POST['numero'];
    $equipo=$_POST['equipo'];
    // capturamos los datos del formulario

    // validación
    if(empty($nombre) || empty($posicion) || empty($numero) || empty($equipo)){
        echo "<script>
        alert('Todos los campos son obligatorios');
        </script>";
    } else {

        $query = "INSERT INTO jugadores(nombre,posicion,numero,id_equipo)
        VALUES('$nombre','$posicion','$numero','$equipo')";

        if(mysqli_query($conn,$query)){
            echo "<script>
            alert('Jugador creado correctamente');
            window.location='../equipo.php?id=".$equipo."';
            </script>";
        } else {
            echo "<script>
            alert('Error al crear jugador');
            </script>";
        }
    }
}
?>

<h2>Nuevo Jugador</h2>

<form method="POST" onsubmit="return validarFormulario()">

<input type="text" name="nombre" placeholder="Nombre" class="form-control mb-2">

<input type="text" name="posicion" placeholder="Posición" class="form-control mb-2">

<input type="number" name="numero" placeholder="Número" class="form-control mb-2">

<select name="equipo" class="form-control mb-2">
<option value="">Seleccione equipo</option>

<?php
$r=mysqli_query($conn,"SELECT * FROM equipos");

while($e=mysqli_fetch_array($r)){
echo "<option value='{$e['id']}'>{$e['nombre']}</option>";
}
?>
</select>

<!-- 🔥 AQUÍ ESTABA EL ERROR -->
<button name="guardar" class="btn btn-success w-100">Guardar</button>

</form>

<?php include("../includes/footer.php"); ?>

<!--