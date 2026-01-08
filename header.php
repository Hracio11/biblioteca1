<?php if (!isset($title)) $title = 'Biblioteca'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($title); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/biblioteca/estilos.css">
</head>
<body>
<nav class="navbar navbar-expand-lg" style="background:#d6e8ff;">
  <div class="container">
    <a class="navbar-brand" href="/biblioteca/">Biblioteca</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/biblioteca/">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="/biblioteca/libros/listar.php">Libros</a></li>
        <li class="nav-item"><a class="nav-link" href="/biblioteca/estudiantes/listar.php">Estudiantes</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="prestamosMenu" role="button" data-bs-toggle="dropdown">Préstamos</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/biblioteca/prestamos/registrar.php">Registrar</a></li>
            <li><a class="dropdown-item" href="/biblioteca/prestamos/listar.php">Listar</a></li>
            <li><a class="dropdown-item" href="/biblioteca/prestamos/vencidos.php">Vencidos</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="/biblioteca/reportes/mas_leidos.php">Reportes</a></li>
      </ul>
    </div>
  </div>
</nav>
<main class="container mt-4">
