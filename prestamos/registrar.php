<?php include("../config/conexion.php");
if ($_POST) {
  $lib = intval($_POST['libro']);
  $est = intval($_POST['estudiante']);
  // Intentar decrementar de forma segura
  $conexion->query("UPDATE libros SET copias_disponibles = copias_disponibles - 1 WHERE id_libro = $lib AND copias_disponibles > 0");
  if ($conexion->affected_rows > 0) {
    $conexion->query("INSERT INTO prestamos (id_libro, id_estudiante, fecha_prestamo, fecha_devolucion, estado)
                      VALUES ($lib, $est, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'prestado')");
    header('Location: listar.php');
    exit;
  } else {
    $error = 'No hay copias disponibles para ese libro.';
  }
}
?>
<?php $title = 'Registrar Préstamo'; include('../header.php'); ?>

<div class="xp-window">
  <div class="xp-title">Registrar Préstamo</div>
  <div class="xp-content">
<form method="post">
  <div class="mb-3">
  <select class="form-select" name="libro">
    <?php
    $libros = $conexion->query("SELECT * FROM libros WHERE copias_disponibles > 0");
    while ($l = $libros->fetch_assoc()) {
      $sel = (isset($_GET['libro']) && intval($_GET['libro']) == $l['id_libro']) ? ' selected' : '';
      echo "<option value='{$l['id_libro']}'$sel>{$l['titulo']}</option>";
    }
    ?>
  </select>
  </div>

  <div class="mb-3">
  <select class="form-select" name="estudiante">
    <?php
    $estudiantes = $conexion->query("SELECT * FROM estudiantes");
    while ($e = $estudiantes->fetch_assoc()) {
      $sel2 = (isset($_GET['estudiante']) && intval($_GET['estudiante']) == $e['id_estudiante']) ? ' selected' : '';
      echo "<option value='{$e['id_estudiante']}'$sel2>{$e['nombre']}</option>";
    }
    ?>
  </select>
  </div>

  <button type="submit" class="btn btn-success">Prestar</button>
</form>
<?php if (isset($error)) echo "<div class='alert alert-danger mt-3'>{$error}</div>"; ?>
<a class="btn btn-secondary mt-3" href="listar.php">Volver a lista de préstamos</a>
  </div>
</div>

<?php include('../footer.php'); ?>
