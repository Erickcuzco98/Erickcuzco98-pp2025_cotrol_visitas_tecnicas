<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel del Técnico</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: #fff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    overflow-x: hidden;
    position: relative;
}
.navbar { background: rgba(255,255,255,0.1); backdrop-filter: blur(6px); }
.card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
}
.card:hover { transform: translateY(-8px); box-shadow: 0 12px 25px rgba(0,0,0,0.3); }
.card-icon { font-size: 2.8rem; color: #fff; }
.card.bg-info { background: linear-gradient(135deg, #00c6ff, #0072ff); }
.card.bg-success { background: linear-gradient(135deg, #38ef7d, #11998e); }
.card.bg-warning { background: linear-gradient(135deg, #f7971e, #ffd200); }
.card.bg-danger { background: linear-gradient(135deg, #ff512f, #dd2476); }
.card.bg-lightblue { background: linear-gradient(135deg, #6a11cb, #2575fc); }
.footer { text-align: center; color: rgba(255,255,255,0.8); margin-top: 50px; }

/* ❄ Copos de nieve */
.snowflake {
    position: fixed;
    top: 0;
    color: #fff;
    font-size: 1.2em;
    opacity: 0.8;
    pointer-events: none;
    animation-name: fall;
    animation-timing-function: linear;
    animation-iteration-count: infinite;
}
@keyframes fall {
    0% { transform: translateY(0) rotate(0deg); opacity: 1; }
    100% { transform: translateY(100vh) rotate(360deg); opacity: 0.3; }
}
</style>
</head>

<body>

<!-- Copos de nieve -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const numFlakes = 40;
    for (let i = 0; i < numFlakes; i++) {
        const flake = document.createElement('div');
        flake.classList.add('snowflake');
        flake.innerHTML = '❄';
        flake.style.left = Math.random() * 100 + 'vw';
        flake.style.animationDuration = 5 + Math.random() * 5 + 's';
        flake.style.fontSize = 12 + Math.random() * 20 + 'px';
        flake.style.animationDelay = Math.random() * 5 + 's';
        document.body.appendChild(flake);
    }
});
</script>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand text-white fw-bold" href="#">⚙️ Panel del Técnico</a>
    <div>
      <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm">
        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
      </a>
    </div>
  </div>
</nav>

<div class="container my-5">
  <div class="text-center mb-5">
    <h1 class="fw-bold text-white">Bienvenido, Técnico 👷‍♂️</h1>
    <p class="lead text-light">Desde aquí puedes gestionar tus visitas, reportes y comunicarte con soporte.</p>
  </div>

  <div class="row g-4 justify-content-center">
      <div class="col-md-3">
          <a href="<?= base_url('tecnico/perfil') ?>" class="text-decoration-none">
              <div class="card bg-info text-center p-4">
                  <i class="bi bi-person-circle card-icon mb-3"></i>
                  <h5 class="card-title">Mi Perfil</h5>
                  <p>Consulta o edita tu información</p>
              </div>
          </a>
      </div>

      <div class="col-md-3">
          <a href="<?= base_url('tecnico/visitas') ?>" class="text-decoration-none">
              <div class="card bg-success text-center p-4">
                  <i class="bi bi-calendar-check-fill card-icon mb-3"></i>
                  <h5 class="card-title">Visitas Asignadas</h5>
                  <p>Consulta tus visitas programadas</p>
              </div>
          </a>
      </div>

      <div class="col-md-3">
          <a href="<?= base_url('tecnico/reportes') ?>" class="text-decoration-none">
              <div class="card bg-warning text-center p-4">
                  <i class="bi bi-file-earmark-text-fill card-icon mb-3"></i>
                  <h5 class="card-title">Reportes</h5>
                  <p>Registra tus reportes diarios</p>
              </div>
          </a>
      </div>

      <div class="col-md-3">
          <a href="<?= base_url('tecnico/soporte') ?>" class="text-decoration-none">
              <div class="card bg-danger text-center p-4">
                  <i class="bi bi-headset card-icon mb-3"></i>
                  <h5 class="card-title">Soporte</h5>
                  <p>Comunícate con el administrador</p>
              </div>
          </a>
      </div>

      <div class="col-md-3">
          <a href="<?= base_url('creditos') ?>" class="text-decoration-none">
              <div class="card bg-lightblue text-center p-4">
                  <i class="bi bi-stars card-icon mb-3"></i>
                  <h5 class="card-title">Créditos</h5>
                  <p>Información del desarrollador y sistema</p>
              </div>
          </a>
      </div>
  </div>
</div>

<div class="footer">
  <p>© <?= date('Y') ?> Sistema de Gestión | Desarrollado por <strong>Erick Cuzco</strong></p>
</div>

</body>
</html>
