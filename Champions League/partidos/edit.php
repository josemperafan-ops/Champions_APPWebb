<?php
include("../config/session.php"); 
// incluimos la sesión para controlar acceso

include("../db.php"); 
// conexión a la base de datos

include("../includes/header.php"); 
// cargamos el header del sistema

$id = $_GET['id'];
// obtenemos el id del partido a editar

$equipo = $_GET['equipo'];
// obtenemos el id del equipo para redirigir después

// Obtener datos actuales
$q = mysqli_query($conn,"SELECT * FROM partidos WHERE id=$id");
// consultamos los datos del partido

$row = mysqli_fetch_array($q);
// guardamos los datos en un arreglo

if(isset($_POST['actualizar'])){
    // verificamos si se envió el formulario

    $goles_local = $_POST['goles_local'];
    $goles_visitante = $_POST['goles_visitante'];
    $fecha = $_POST['fecha'];
    // capturamos los nuevos datos

    // validación de campos vacíos
    if($goles_local === "" || $goles_visitante === "" || $fecha === ""){
        echo "<script>
        alert('Todos los campos son obligatorios');
        </script>";
    } else {

        $update = "UPDATE partidos SET 
        goles_local='$goles_local',
        goles_visitante='$goles_visitante',
        fecha='$fecha'
        WHERE id=$id";
        // preparamos la consulta de actualización

        if(mysqli_query($conn,$update)){
            // ejecutamos la actualización

            echo "<script>
            alert('Partido actualizado correctamente');
            window.location='../equipo.php?id=".$equipo."';
            </script>";
            // alerta y redirección al equipo

            exit();
            // detenemos la ejecución para asegurar la redirección

        }else{
            echo "<script>
            alert('Error al actualizar el partido');
            </script>";
            // mostramos error si falla la consulta
        }
    }
}
?>

<h2>Editar Partido</h2>

<form method="POST" onsubmit="return validarFormulario()">
<!-- usamos POST y validamos antes de enviar -->

<input type="number" name="goles_local" value="<?php echo $row['goles_local']; ?>" class="form-control mb-2">
<!-- mostramos los goles actuales del equipo local -->

<input type="number" name="goles_visitante" value="<?php echo $row['goles_visitante']; ?>" class="form-control mb-2">
<!-- mostramos los goles del visitante -->

<input type="date" name="fecha" value="<?php echo $row['fecha']; ?>" class="form-control mb-2">
<!-- mostramos la fecha actual -->

<button name="actualizar" class="btn btn-warning w-100">Actualizar</button>
<!-- botón para guardar cambios -->

</form>

<a href="../equipo.php?id=<?php echo $equipo; ?>" class="btn btn-secondary mt-3">
⬅ Volver
</a>

<?php include("../includes/footer.php"); ?>
<!-- incluimos el footer -->