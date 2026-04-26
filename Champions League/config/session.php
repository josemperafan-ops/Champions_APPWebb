<?php
session_start(); // Inicia la sesión

if(!isset($_SESSION['usuario'])){ // Verifica si no hay usuario en sesión
    header("Location: ../login.php"); // Redirige al login
    exit(); // Detiene la ejecución
}
?>