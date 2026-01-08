<?php include("../config/conexion.php");
if ($_POST) {
  $titulo = $conexion->real_escape_string($_POST['titulo']);
  $autor = $conexion->real_escape_string($_POST['autor']);
  $copias = intval($_POST['copias']);
  $sql = "INSERT INTO libros (titulo, autor, total_copias, copias_disponibles)
          VALUES ('$titulo', '$autor', $copias, $copias)";
  $conexion->query($sql);
  header('Location: listar.php');
  exit;
}
?>
<?php $title = 'Registrar Libro'; include('../header.php'); ?>

<div class="xp-window">
  <div class="xp-title">Registrar Libro</div>
  <div class="xp-content">
<form method="post">
  <div class="mb-3"><input class="form-control" type="text" name="titulo" placeholder="Título" required></div>
  <div class="mb-3"><input class="form-control" type="text" name="autor" placeholder="Autor" required></div>
  <div class="mb-3"><input class="form-control" type="number" name="copias" placeholder="Copias" required></div>
  <button type="submit" class="btn btn-primary">Guardar</button>
</form>
  </div>
</div>

<?php include('../footer.php'); ?>
