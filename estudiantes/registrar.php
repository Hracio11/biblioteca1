<?php include("../config/conexion.php");
if ($_POST) {
  $nombre = $conexion->real_escape_string($_POST['nombre']);
  $grado = $conexion->real_escape_string($_POST['grado']);
  $conexion->query("INSERT INTO estudiantes (nombre, grado) VALUES ('$nombre', '$grado')");
  header('Location: listar.php');
  exit;
}
?>
<?php $title = 'Registrar Estudiante'; include('../header.php'); ?>

<div class="xp-window">
  <div class="xp-title">Registrar Estudiante</div>
  <div class="xp-content">    

<form method="post">
  <div class="mb-3"><input class="form-control" type="text" name="nombre" placeholder="Nombre" required></div>
  <div class="mb-3"><input class="form-control" type="text" name="grado" placeholder="Grado" required></div>
  <button type="submit" class="btn btn-primary">Registrar</button>
</form>

  </div>
</div>

<?php include('../footer.php'); ?>
