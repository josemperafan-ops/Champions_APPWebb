<?php
include("../config/session.php"); 
// controla acceso por sesión

include("../db.php"); 
// conexión a la base de datos

include("../includes/header.php"); 
// header del sistema

$id = $_GET['id']; 
// id del jugador a editar

$equipo_id = $_GET['equipo']; 
// id del equipo para redirigir después

// obtener datos actuales del jugador
$q = mysqli_query($conn,"SELECT * FROM jugadores WHERE id=$id");

// guardar datos en arreglo
$row = mysqli_fetch_array($q);

// validar si se envió el formulario
if(isset($_POST['actualizar'])){

    // capturar datos
    $nombre = $_POST['nombre'];
    $posicion = $_POST['posicion'];
    $numero = $_POST['numero'];

    // validar campos vacíos
    if(empty($nombre) || empty($posicion) || empty($numero)){
        echo "<script>
        alert('Todos los campos son obligatorios');
        </script>";
    } else {

        // consulta UPDATE
        $update = "UPDATE jugadores SET 
        nombre='$nombre',
        posicion='$posicion',
        numero='$numero'
        WHERE id=$id";

        // ejecutar actualización
        if(mysqli_query($conn,$update)){
            echo "<script>
            alert('Jugador actualizado correctamente');
            window.location='../equipo.php?id=".$equipo_id."';
            </script>";
            exit();
        }else{
            echo "<script>
            alert('Error al actualizar el jugador');
            </script>";
        }
    }
}
?>

<h2>Editar Jugador</h2>

<form method="POST" onsubmit="return validarFormulario()">

<input type="text" name="nombre" 
value="<?php echo $row['nombre']; ?>" 
class="form-control mb-2">
<!-- usamos POST y validamos antes de enviar -->

<input type="text" name="posicion" 
value="<?php echo $row['posicion']; ?>" 
class="form-control mb-2">
<!-- mostramos la posición actual del jugador -->

<input type="number" name="numero" 
value="<?php echo $row['numero']; ?>" 
class="form-control mb-2">
<!-- mostramos el número actual del jugador -->

<button name="actualizar" class="btn btn-warning w-100">
Actualizar
</button>
<!-- botón para actualizar el jugador -->

</form>

<a href="../equipo.php?id=<?php echo $equipo_id; ?>" class="btn btn-secondary mt-3">
⬅ Volver
</a>

<?php include("../includes/footer.php"); ?>