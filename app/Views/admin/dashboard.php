<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel del Administrador</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
  body{
    margin:0;
    min-height:100vh;
    color:#fff;
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    overflow:hidden;
    position:relative;
    background: url('<?= base_url('uploads/inicio.jpg') ?>') center/cover fixed no-repeat;
  }

  body::before{
    content:"";
    position:fixed; inset:0;
    background:rgba(0,0,0,0.55);
    backdrop-filter: blur(2px);
    z-index:-1;
  }

  .snowflake{
    position:fixed; top:0;
    color:#fff; opacity:.9;
    font-size:1.2em; pointer-events:none;
    animation: fall linear infinite;
  }
  @keyframes fall{
    0%{ transform: translateY(-5vh) rotate(0deg); opacity:.95; }
    100%{ transform: translateY(105vh) rotate(360deg); opacity:.35; }
  }

  .navbar{
    background-color: rgba(255,255,255,0.12);
    backdrop-filter: blur(8px);
    box-shadow: 0 3px 15px rgba(0,0,0,.25);
  }
  .navbar-brand{ font-weight:700; color:#fff !important; }

  .logout-btn{
    background:#dc3545; color:#fff; border:none;
    border-radius:10px; padding:8px 15px;
  }
  .logout-btn:hover{ filter:brightness(1.05); }

  .card{
    border:none; border-radius:20px;
    box-shadow:0 12px 28px rgba(0,0,0,.35);
    transition:.25s ease;
  }
  .card:hover{ transform: translateY(-8px); box-shadow:0 16px 36px rgba(0,0,0,.45); }
  .card-icon{ font-size:2.8rem; color:#fff; }
  .card-title{ font-weight:700; color:#fff; }

  .bg-primary{ background: linear-gradient(135deg, #007bff, #00a8ff); }
  .bg-success{ background: linear-gradient(135deg, #28a745, #5fdc82); }
  .bg-info{ background: linear-gradient(135deg, #0dcaf0, #57d0ff); }

  .footer{ color:#e8f3ffcc; text-align:center; margin-top:60px; }
</style>
</head>
<body>

<script>
document.addEventListener('DOMContentLoaded', ()=>{
  const N = 42;
  for(let i=0;i<N;i++){
    const f = document.createElement('div');
    f.className = 'snowflake';
    f.textContent = '❄';
    f.style.left = Math.random()*100 + 'vw';
    f.style.fontSize = (12 + Math.random()*18) + 'px';
    f.style.animationDuration = (6 + Math.random()*6) + 's';
    f.style.animationDelay = (Math.random()*4) + 's';
    document.body.appendChild(f);
  }
});
</script>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="#">🎓 Panel del Administrador</a>
    <div class="d-flex">
      <button id="logoutBtn" class="logout-btn">
        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
      </button>
    </div>
  </div>
</nav>

<div class="container my-5 text-center">
  <h1 class="fw-bold text-white mb-3">Bienvenido, Administrador 👋</h1>
  <p class="lead text-light mb-5">Desde este panel puedes gestionar usuarios, técnicos y visualizar los créditos.</p>

  <div class="row g-4 justify-content-center">
    <div class="col-md-4">
      <a href="<?= base_url('usuarios') ?>" class="text-decoration-none">
        <div class="card bg-primary text-center p-4">
          <i class="bi bi-people-fill card-icon mb-3"></i>
          <h5 class="card-title">Gestionar Usuarios</h5>
          <p>Ver, crear, editar o eliminar usuarios</p>
        </div>
      </a>
    </div>

    <div class="col-md-4">
      <a href="<?= base_url('admin/tecnicos') ?>" class="text-decoration-none">
        <div class="card bg-success text-center p-4">
          <i class="bi bi-person-gear card-icon mb-3"></i>
          <h5 class="card-title">Gestión de Técnicos</h5>
          <p>Control y administración de técnicos</p>
        </div>
      </a>
    </div>

    <div class="col-md-4">
      <a href="<?= base_url('creditos') ?>" class="text-decoration-none">
        <div class="card bg-info text-center p-4">
          <i class="bi bi-stars card-icon mb-3"></i>
          <h5 class="card-title">Créditos</h5>
          <p>Información sobre el desarrollador del sistema</p>
        </div>
      </a>
    </div>
  </div>

  <div class="footer">
    <p>© <?= date('Y') ?> Sistema de Gestión | Desarrollado por <strong>Erick Cuzco</strong></p>
  </div>
</div>

<script>
document.getElementById("logoutBtn").addEventListener("click", function () {
  Swal.fire({
    title: "¿Cerrar sesión?",
    text: "Tu sesión actual se cerrará.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#dc3545",
    cancelButtonColor: "#6c757d",
    confirmButtonText: "Sí, cerrar sesión",
    cancelButtonText: "Cancelar"
  }).then((r)=>{ if(r.isConfirmed) location.href = "<?= base_url('logout') ?>"; });
});
</script>

</body>
</html>
