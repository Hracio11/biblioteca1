<?php include("../config/conexion.php");
$title = 'Libros más leídos';
include('../header.php');
?>

<div class="xp-window">
  <div class="xp-title">Libros más leídos</div>
  <div class="xp-content">
  <h1 class="mb-3">Libros más leídos</h1>
  <div class="table-responsive">
  <table class="table table-striped table-hover w-100">
    <tr><th>Título</th><th>Veces</th></tr>
<?php
$sql = "SELECT l.titulo, COUNT(*) AS veces
FROM prestamos p
JOIN libros l ON p.id_libro = l.id_libro
GROUP BY l.titulo
ORDER BY veces DESC";
$result = $conexion->query($sql);
while ($r = $result->fetch_assoc()) {
  echo "<tr><td>{$r['titulo']}</td><td>{$r['veces']}</td></tr>";
}
?>
  </table>
  </div>
  </div>
</div>

<?php include('../footer.php'); ?>
