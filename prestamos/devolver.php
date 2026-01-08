<?php include("../config/conexion.php");
if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $conexion->query("UPDATE prestamos SET estado='devuelto' WHERE id_prestamo=$id");
  $conexion->query("UPDATE libros SET copias_disponibles = copias_disponibles + 1
                    WHERE id_libro = (SELECT id_libro FROM prestamos WHERE id_prestamo=$id LIMIT 1)");
  header('Location: listar.php');
  exit;
}
?>
<?php $title = 'Devolver préstamo'; include('../header.php'); ?>

<div class="xp-window">
  <div class="xp-title">Devolver préstamo</div>
  <div class="xp-content">
  <h1 class="mb-3">Devolver préstamo</h1>
  <form method="post">
    <div class="mb-3"><input class="form-control" type="number" name="id_prestamo" placeholder="ID préstamo" required></div>
    <button type="submit" class="btn btn-danger">Marcar devuelto</button>
  </form>
<?php
if (
  
  $_POST) {
  $id = intval($_POST['id_prestamo']);
  $conexion->query("UPDATE prestamos SET estado='devuelto' WHERE id_prestamo=$id");
  $conexion->query("UPDATE libros SET copias_disponibles = copias_disponibles + 1
                    WHERE id_libro = (SELECT id_libro FROM prestamos WHERE id_prestamo=$id LIMIT 1)");
  echo "<p class='mt-3 text-success'>Préstamo $id marcado como devuelto.</p>";
}
?>
  </div>
</div>

<?php include('../footer.php'); ?>
