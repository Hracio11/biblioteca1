<?php include("config/conexion.php");
$title = 'Dashboard';
include('header.php');

// Consultas para el dashboard
$total_libros = $conexion->query("SELECT COUNT(*) AS c FROM libros")->fetch_assoc()['c'];
$total_estudiantes = $conexion->query("SELECT COUNT(*) AS c FROM estudiantes")->fetch_assoc()['c'];
$prestamos_activos = $conexion->query("SELECT COUNT(*) AS c FROM prestamos WHERE estado='prestado'")->fetch_assoc()['c'];
$prestamos_vencidos = $conexion->query("SELECT COUNT(*) AS c FROM prestamos WHERE estado='prestado' AND fecha_devolucion < CURDATE()")->fetch_assoc()['c'];

?>

<div class="xp-window">
  <div class="xp-title">Dashboard</div>
  <div class="xp-content">
    <div class="row">
      <div class="col-md-3 mb-3">
        <div class="card">
          <div class="card-body">
            <h5>Total libros</h5>
            <p class="display-6"><?php echo $total_libros; ?></p>
            <a class="btn btn-primary" href="libros/listar.php">Ver libros</a>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="card">
          <div class="card-body">
            <h5>Total estudiantes</h5>
            <p class="display-6"><?php echo $total_estudiantes; ?></p>
            <a class="btn btn-primary" href="estudiantes/listar.php">Ver estudiantes</a>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="card">
          <div class="card-body">
            <h5>Préstamos activos</h5>
            <p class="display-6"><?php echo $prestamos_activos; ?></p>
            <a class="btn btn-primary" href="prestamos/listar.php">Ver préstamos</a>
          </div>
        </div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="card">
          <div class="card-body">
            <h5>Préstamos vencidos</h5>
            <p class="display-6"><?php echo $prestamos_vencidos; ?></p>
            <a class="btn btn-danger" href="prestamos/vencidos.php">Ver vencidos</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('footer.php'); ?>