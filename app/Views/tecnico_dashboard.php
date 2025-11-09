<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Técnico | Control de Visitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #eef2f7;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            background: linear-gradient(90deg, #2a5298, #1e3c72);
        }
        .navbar-brand {
            color: white !important;
            font-weight: 600;
        }
        .card {
            border: none;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-radius: 1rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><i class="bi bi-tools"></i> Panel del Técnico</a>
    <div class="d-flex">
      <a href="<?= base_url('/dashboard/logout') ?>" class="btn btn-light btn-sm">
        <i class="bi bi-box-arrow-right"></i> Cerrar sesión
      </a>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h3 class="mb-4 text-center text-primary">Bienvenido, <?= session()->get('usuario_nombre'); ?></h3>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card text-center p-4">
                <i class="bi bi-geo-alt-fill text-danger fs-1"></i>
                <h5 class="mt-3">Registrar Visita</h5>
                <p>Ingresa los detalles de tus visitas técnicas.</p>
                <a href="#" class="btn btn-danger">Registrar</a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-center p-4">
                <i class="bi bi-journal-text text-success fs-1"></i>
                <h5 class="mt-3">Historial de Visitas</h5>
                <p>Consulta tus visitas técnicas anteriores.</p>
                <a href="#" class="btn btn-success">Ver historial</a>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <p class="text-muted">© 2025 Sistema de Control de Visitas Técnicas<br>
        <small>Desarrollado por Erick Cuzco</small></p>
    </div>
</div>

</body>
</html>