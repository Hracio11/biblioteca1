<?php include("../config/conexion.php");
$title = 'Estudiantes';
include('../header.php');
?>

<div class="xp-window">
  <div class="xp-title">Estudiantes</div>
  <div class="xp-content">
  <h1 class="mb-3">Estudiantes</h1>
  <a class="btn btn-primary mb-3" href="registrar.php">Registrar estudiante</a>
  <div class="table-responsive">
  <table class="table table-striped table-hover w-100">
    <tr><th>Nombre</th><th>Grado</th><th>Acciones</th></tr>
<?php
$result = $conexion->query("SELECT * FROM estudiantes");
while ($r = $result->fetch_assoc()) {
  echo "<tr><td>{$r['nombre']}</td><td>{$r['grado']}</td><td><a class=\"btn btn-success btn-sm\" href=\"../prestamos/registrar.php?estudiante={$r['id_estudiante']}\">Prestar</a></td></tr>";
}
?>
  </table>
  </div>
  </div>
</div>

<?php include('../footer.php'); ?>