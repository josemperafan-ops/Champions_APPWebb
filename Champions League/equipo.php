<?php
include("config/session.php");
include("db.php");
include("includes/header.php");

// validar id
if(!isset($_GET['id'])){
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// obtener equipo
$eq = mysqli_query($conn,"SELECT * FROM equipos WHERE id=$id");
$equipo = mysqli_fetch_array($eq);
?>

<h2 class="text-center mb-4">⚽ <?php echo $equipo['nombre']; ?></h2>

<!-- BOTONES -->
<div class="mb-3">
<a href="jugadores/create.php?id_equipo=<?php echo $id; ?>" class="btn btn-primary">➕ Jugador</a>
<a href="partidos/create.php?id_equipo=<?php echo $id; ?>" class="btn btn-success">➕ Partido</a>
</div>

<!-- ================= JUGADORES ================= -->
<h3>👤 Jugadores</h3>

<table class="table table-dark table-hover text-center">
<tr>
<th>Nombre</th>
<th>Posición</th>
<th>Número</th>
<th>Acciones</th>
</tr>

<?php
$r = mysqli_query($conn,"SELECT * FROM jugadores WHERE id_equipo=$id");

while($j = mysqli_fetch_array($r)){
?>

<tr>
<td><?php echo $j['nombre']; ?></td>
<td><?php echo $j['posicion']; ?></td>
<td><?php echo $j['numero']; ?></td>

<td>
<a href="jugadores/edit.php?id=<?php echo $j['id']; ?>&equipo=<?php echo $id; ?>" class="btn btn-warning btn-sm">Editar</a>

<a href="jugadores/delete.php?id=<?php echo $j['id']; ?>&equipo=<?php echo $id; ?>" 
onclick="return confirm('¿Eliminar jugador?')" 
class="btn btn-danger btn-sm">
Eliminar
</a>
</td>
</tr>

<?php } ?>

</table>

<!-- ================= PARTIDOS ================= -->
<h3 class="mt-4">⚽ Partidos</h3>

<table class="table table-dark table-hover text-center">
<tr>
<th>Local</th>
<th>Resultado</th>
<th>Visitante</th>
<th>Fecha</th>
<th>Acciones</th>
</tr>

<?php
$q = "SELECT p.*, e1.nombre AS local, e2.nombre AS visitante
FROM partidos p
JOIN equipos e1 ON p.equipo_local = e1.id
JOIN equipos e2 ON p.equipo_visitante = e2.id
WHERE p.equipo_local = $id OR p.equipo_visitante = $id";

$r = mysqli_query($conn,$q);

while($p = mysqli_fetch_array($r)){
?>

<tr>
<td><?php echo $p['local']; ?></td>

<td class="fw-bold text-warning">
<?php echo $p['goles_local']." - ".$p['goles_visitante']; ?>
</td>

<td><?php echo $p['visitante']; ?></td>

<td><?php echo $p['fecha']; ?></td>

<td>
<a href="partidos/edit.php?id=<?php echo $p['id']; ?>&equipo=<?php echo $id; ?>" class="btn btn-warning btn-sm">Editar</a>

<a href="partidos/delete.php?id=<?php echo $p['id']; ?>&equipo=<?php echo $id; ?>" 
onclick="return confirm('¿Eliminar partido?')" 
class="btn btn-danger btn-sm">
Eliminar
</a>
</td>
</tr>

<?php } ?>

</table>

<a href="index.php" class="btn btn-secondary">⬅ Volver</a>

<?php include("includes/footer.php"); ?>
