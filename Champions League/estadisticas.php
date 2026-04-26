<?php
include("config/session.php"); 
// incluimos la sesión para validar acceso

include("db.php"); 
// conexión a la base de datos

include("includes/header.php"); 
// cargamos el header del sistema

// equipo seleccionado
$equipo_id = isset($_GET['equipo']) ? intval($_GET['equipo']) : 0;
// obtenemos el id del equipo seleccionado (si no hay, queda en 0)
?>

<h2 class="text-center mb-4">📊 Estadísticas por Equipo</h2>
<!-- título principal -->

<!-- SELECT DE EQUIPOS -->
<form method="GET" class="text-center mb-4">
<!-- usamos GET para recargar la página con el equipo seleccionado -->

<select name="equipo" class="form-control w-50 mx-auto mb-2" required>
<!-- lista desplegable de equipos -->

<option value="">Seleccione un equipo</option>

<?php
$q = mysqli_query($conn,"SELECT * FROM equipos");
// consultamos todos los equipos

while($e = mysqli_fetch_array($q)){
    // recorremos los equipos

    $selected = ($equipo_id == $e['id']) ? "selected" : "";
    // dejamos seleccionado el equipo actual

    echo "<option value='{$e['id']}' $selected>{$e['nombre']}</option>";
    // mostramos cada equipo como opción
}
?>

</select>

<button class="btn btn-primary">Ver estadísticas</button>
<!-- botón para mostrar estadísticas -->

</form>

<?php if($equipo_id){ ?>
<!-- validamos que se haya seleccionado un equipo -->

<?php
// nombre del equipo
$eq = mysqli_query($conn,"SELECT nombre FROM equipos WHERE id=$equipo_id");
// consultamos el nombre del equipo

$equipo = mysqli_fetch_array($eq);
// guardamos el nombre
?>

<h3 class="text-center mb-4">⚽ <?php echo $equipo['nombre']; ?></h3>
<!-- mostramos el nombre del equipo -->

<!-- ================= GOLES ================= -->
<h4>Goles Totales</h4>

<table class="table table-dark text-center">
<tr>
<th>Equipo</th>
<th>Total Goles</th>
</tr>

<?php
$query1 = "SELECT 
e.nombre,
SUM(
CASE 
    WHEN e.id = p.equipo_local THEN p.goles_local
    WHEN e.id = p.equipo_visitante THEN p.goles_visitante
END
) AS total_goles
FROM equipos e
LEFT JOIN partidos p 
ON e.id = p.equipo_local OR e.id = p.equipo_visitante
WHERE e.id = $equipo_id
GROUP BY e.id";
// calculamos el total de goles del equipo (como local y visitante)

$r1 = mysqli_query($conn,$query1);
// ejecutamos la consulta

if(mysqli_num_rows($r1) > 0){
    $row1 = mysqli_fetch_array($r1);
    $total_goles = $row1['total_goles'] ?? 0;
    // guardamos el total de goles
} else {
    $total_goles = 0;
    // si no hay datos, dejamos en 0
}
?>

<tr>
<td><?php echo $equipo['nombre']; ?></td>
<td><?php echo $total_goles; ?></td>
</tr>

</table>

<!-- ================= GANADOS ================= -->
<h4 class="mt-4">Partidos Ganados</h4>

<table class="table table-dark text-center">
<tr>
<th>Equipo</th>
<th>Ganados</th>
</tr>

<?php
$query2 = "SELECT 
e.nombre,
COUNT(*) AS ganados
FROM equipos e
LEFT JOIN partidos p 
ON e.id = p.equipo_local OR e.id = p.equipo_visitante
WHERE e.id = $equipo_id AND (
    (p.equipo_local = e.id AND p.goles_local > p.goles_visitante)
    OR
    (p.equipo_visitante = e.id AND p.goles_visitante > p.goles_local)
)
GROUP BY e.id";
// contamos los partidos ganados según si fue local o visitante

$r2 = mysqli_query($conn,$query2);
// ejecutamos la consulta

if(mysqli_num_rows($r2) > 0){
    $row2 = mysqli_fetch_array($r2);
    $ganados = $row2['ganados'];
    // guardamos los partidos ganados
} else {
    $ganados = 0;
    // si no hay datos, dejamos en 0
}
?>

<tr>
<td><?php echo $equipo['nombre']; ?></td>
<td><?php echo $ganados; ?></td>
</tr>

</table>

<?php } ?>

<a href="index.php" class="btn btn-secondary mt-3"> Volver</a>
<!-- botón para regresar al inicio -->

<?php include("includes/footer.php"); ?>
<!-- incluimos el footer -->