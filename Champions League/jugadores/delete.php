<?php
include("../db.php"); 
// conexión a la base de datos

$id = $_GET['id']; 
// id del jugador a eliminar

$equipo_id = $_GET['equipo']; 
// id del equipo para volver después

// ejecutamos la eliminación
if(mysqli_query($conn,"DELETE FROM jugadores WHERE id=$id")){
    
    // eliminación exitosa
    echo "<script>
    alert('Jugador eliminado correctamente');
    window.location='../equipo.php?id=".$equipo_id."';
    </script>";

} else {

    // error al eliminar
    echo "<script>
    alert('Error al eliminar el jugador');
    window.location='../equipo.php?id=".$equipo_id."';
    </script>";
}
?>