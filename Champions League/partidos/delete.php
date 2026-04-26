<?php
include("../db.php"); 
// conexión a la base de datos

$id = $_GET['id'];
// id del partido a eliminar

$equipo = $_GET['equipo'];
// id del equipo para regresar después

// ejecutar eliminación
if(mysqli_query($conn,"DELETE FROM partidos WHERE id=$id")){

    // éxito
    echo "<script>
    alert('Partido eliminado correctamente');
    window.location='../equipo.php?id=".$equipo."';
    </script>";

} else {

    // error
    echo "<script>
    alert('Error al eliminar el partido');
    window.location='../equipo.php?id=".$equipo."';
    </script>";
}
?>