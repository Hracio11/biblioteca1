<?php include("../config/conexion.php");
$title = 'Libros';
include('../header.php');

?>

<div class="xp-window">
  <div class="xp-title">Libros</div>
  <div class="xp-content">
    <a class="btn btn-primary mb-3" href="registrar.php">Registrar libro</a>
    <div class="table-responsive">
    <table class="table table-striped table-hover w-100">
<tr>
  <th>Título</th>
  <th>Autor</th>
  <th>Disponibles</th>
  <th>Acciones</th>
</tr>

<?php
$resultado = $conexion->query("SELECT * FROM libros");
while ($libro = $resultado->fetch_assoc()) {
  echo "<tr>
    <td>{$libro['titulo']}</td>
    <td>{$libro['autor']}</td>
    <td>{$libro['copias_disponibles']}</td>
    <td><a class=\"btn btn-success btn-sm\" href=\"../prestamos/registrar.php?libro={$libro['id_libro']}\">Prestar</a></td>
  </tr>";
}
?>
</table>
    </div>
  </div>
</div>

<?php include('../footer.php'); ?>
