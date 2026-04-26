<?php
session_start();

// destruir sesión
session_unset();
session_destroy();

// eliminar cookie (opcional pero suma puntos)
setcookie("usuario","",time()-3600);

// redirigir al login
header("Location: login.php");
exit();
?>