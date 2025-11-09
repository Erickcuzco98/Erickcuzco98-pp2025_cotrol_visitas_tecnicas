<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">
      <i class="bi bi-shield-lock"></i> Sistema de Control
    </a>
    <div class="d-flex">
      <span class="navbar-text text-white me-3">
        <i class="bi bi-person-circle"></i> <?= session('nombre'); ?> (<?= ucfirst(session('rol')); ?>)
      </span>
      <a href="<?= base_url('/logout') ?>" class="btn btn-light btn-sm">
        <i class="bi bi-box-arrow-right"></i> Salir
      </a>
    </div>
  </div>
</nav>
