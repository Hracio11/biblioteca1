<?php include("../config/conexion.php");
$title = 'Préstamos vencidos';
include('../header.php');
?>

<div class="xp-window">
  <div class="xp-title">Préstamos vencidos</div>
  <div class="xp-content">
  <h1 class="mb-3">Préstamos vencidos</h1>
  <div class="table-responsive">
  <table class="table table-striped table-hover w-100">
    <tr><th>Estudiante</th><th>Libro</th><th>Fecha devolución</th><th>Acciones</th></tr>
<?php
$sql = "SELECT p.id_prestamo, e.nombre, l.titulo, p.fecha_devolucion
FROM prestamos p
JOIN estudiantes e ON p.id_estudiante = e.id_estudiante
JOIN libros l ON p.id_libro = l.id_libro
WHERE p.estado='prestado'
AND p.fecha_devolucion < CURDATE()";
$result = $conexion->query($sql);
while ($row = $result->fetch_assoc()) {
  echo "<tr><td>{$row['nombre']}</td><td>{$row['titulo']}</td><td>{$row['fecha_devolucion']}</td><td><a class='btn btn-danger btn-sm' href='devolver.php?id={$row['id_prestamo']}'>Marcar devuelto</a></td></tr>";
}
?>
  </table>
  </div>
  </div>
</div>

<?php include('../footer.php'); ?>
