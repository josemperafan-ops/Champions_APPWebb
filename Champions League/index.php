<?php
include("config/session.php");
include("db.php");
include("includes/header.php");
?>

<h1 class="text-center mb-4">⚽ Equipos Champions League</h1>

<!--  BOTONES PRINCIPALES -->
<div class="text-center mb-4">

<a href="partidos/lista.php" class="btn btn-info btn-lg me-2">
⚽ Partidos jugados esta temporada
</a>

<a href="estadisticas.php" class="btn btn-warning btn-lg">
📊 Ver estadísticas
</a>

</div>

<div class="row">

<?php
$q = "SELECT * FROM equipos";
$r = mysqli_query($conn,$q);

while($e = mysqli_fetch_array($r)){
?>

<div class="col-md-3 mb-4">
<div class="card bg-dark text-white text-center p-3">

<img src="img/<?php echo $e['nombre']; ?>.png" width="80" class="mx-auto mb-2">

<h5><?php echo $e['nombre']; ?></h5>

<a href="equipo.php?id=<?php echo $e['id']; ?>" class="btn btn-primary btn-sm mt-2">
Ver información
</a>

</div>
</div>

<?php } ?>

</div>

<?php include("includes/footer.php"); ?>