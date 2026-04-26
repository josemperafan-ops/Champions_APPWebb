<?php
// Conexión a la base de datos
$conn = mysqli_connect("localhost", "root", "", "champions_league");

// Verificar conexión
if(!$conn){
    die("Error de conexión: " . mysqli_connect_error());
}
?>