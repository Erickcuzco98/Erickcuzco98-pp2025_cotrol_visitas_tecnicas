<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel Principal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><i class="fa-solid fa-network-wired"></i> Visitas Técnicas</a>
    <div class="d-flex">
      <span class="navbar-text text-white me-3">
        <i class="fa-solid fa-user"></i> <?= $usuario['nombre'] ?> (<?= $usuario['rol'] ?>)
      </span>
      <a href="<?= base_url('/logout') ?>" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h2 class="mb-4"><i class="fa-solid fa-table-list"></i> Bienvenido al panel de control</h2>
  <div class="alert alert-info">Aquí podrás gestionar tus visitas técnicas, zonas y comercios.</div>
</div>
</body>
</html>