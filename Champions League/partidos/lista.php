<?php
include("../config/session.php"); 
// incluimos la sesión para controlar acceso

include("../db.php"); 
// conexión a la base de datos

include("../includes/header.php"); 
// cargamos el header del sistema
?>

<h2 class="text-center mb-4">⚽ Partidos jugados esta Temporada</h2>
<!-- título centrado de la sección -->

<table class="table table-dark table-hover text-center">
<!-- tabla con estilos de bootstrap -->

<tr>
<th>Local</th>
<th>Resultado</th>
<th>Visitante</th>
<th>Fecha</th>
</tr>
<!-- encabezados de la tabla -->

<?php

$query = "SELECT 
e1.nombre AS equipo_local,
e2.nombre AS equipo_visitante,
p.goles_local,
p.goles_visitante,
p.fecha
FROM partidos p
JOIN equipos e1 ON p.equipo_local = e1.id
JOIN equipos e2 ON p.equipo_visitante = e2.id
ORDER BY p.fecha DESC";
// hacemos una consulta que une partidos con equipos para mostrar nombres en lugar de ids

$result = mysqli_query($conn,$query);
// ejecutamos la consulta

while($row = mysqli_fetch_array($result)){
// recorremos todos los partidos obtenidos
?>

<tr>

<td><?php echo $row['equipo_local']; ?></td>
<!-- mostramos el nombre del equipo local -->

<td class="fw-bold text-warning">
<?php echo $row['goles_local']." - ".$row['goles_visitante']; ?>
</td>
<!-- mostramos el resultado del partido -->

<td><?php echo $row['equipo_visitante']; ?></td>
<!-- mostramos el equipo visitante -->

<td><?php echo $row['fecha']; ?></td>
<!-- mostramos la fecha del partido -->

</tr>

<?php } ?>

</table>

<?php include("../includes/footer.php"); ?>
<!-- incluimos el footer -->