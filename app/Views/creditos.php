<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Créditos del Sistema</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
  margin: 0;
  padding: 0;
  min-height: 100vh;
  background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
  color: #e9f3ff;
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  overflow-y: auto;
}

/* Contenedor principal */
.container-creditos {
  max-width: 1200px;
  margin: 50px auto;
  text-align: center;
  background: rgba(15, 25, 35, 0.7);
  border-radius: 20px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.5);
  padding: 40px 30px;
  backdrop-filter: blur(6px);
}

/* Fila de logos */
.cards-row {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 40px;
  flex-wrap: wrap;
  margin-bottom: 40px;
}

/* Cards verdes para logos */
.card-logo {
  width: 260px;
  height: 170px;
  background: linear-gradient(135deg, #38ef7d, #11998e);
  border-radius: 20px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.3);
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.4s ease, box-shadow 0.4s ease;
  overflow: hidden;
}
.card-logo:hover {
  transform: scale(1.08);
  box-shadow: 0 14px 35px rgba(0,0,0,0.5);
}

/* Imágenes dentro de los cards */
.card-logo img {
  width: 90%;
  height: auto;
  object-fit: contain;
  filter: drop-shadow(0 3px 6px rgba(0,0,0,0.5));
  transition: transform 0.4s ease;
}
.card-logo:hover img {
  transform: scale(1.12);
}

/* Foto circular */
.avatar-ring {
  width: 220px;
  height: 220px;
  border-radius: 50%;
  background: radial-gradient(closest-side, #1b3456, #0f223b);
  padding: 10px;
  box-shadow:
    0 0 0 3px #163357,
    0 0 20px 6px #1aa3ff33,
    0 20px 40px rgba(0,0,0,.45);
  overflow: hidden;
  transition: transform 0.4s ease;
}
.avatar-ring:hover {
  transform: scale(1.08);
}
.avatar-ring img {
  width: 100%;
  height: 100%;
  border-radius: 50%;
  object-fit: cover;
  transform: scale(1.02);
}

/* Títulos */
.title {
  font-size: 2.2rem;
  font-weight: 700;
  margin-top: 10px;
  color: #ffffff;
  text-shadow: 0 0 15px rgba(0, 180, 255, 0.6);
}
.subtitle {
  font-size: 1.1rem;
  color: #cfd8dc;
}

/* Bloque de créditos */
.creditos {
  margin-top: 30px;
  border-top: 1px solid rgba(255,255,255,0.1);
  padding-top: 20px;
}
.creditos h4 {
  font-weight: bold;
}
.creditos p {
  color: #d0dce5;
  margin-bottom: 10px;
}

/* Botón */
.btn-volver {
  background: linear-gradient(135deg, #00b4db, #0083b0);
  border: none;
  color: white;
  font-weight: bold;
  border-radius: 10px;
  padding: 12px 25px;
  margin-top: 30px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.3);
  transition: all 0.3s ease;
}
.btn-volver:hover {
  transform: translateY(-3px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.4);
}

/* Confeti */
.confetti {
  position: fixed;
  top: -12px;
  width: 8px;
  height: 12px;
  opacity: .95;
  pointer-events: none;
  animation: fall linear forwards;
  z-index: 9999;
}
@keyframes fall {
  to { transform: translate3d(var(--x, 0), 110vh, 0) rotate(720deg); opacity:.4; }
}

/* Responsivo */
@media (max-width: 992px) {
  .card-logo {
    width: 220px;
    height: 150px;
  }
  .avatar-ring {
    width: 180px;
    height: 180px;
  }
}
@media (max-width: 768px) {
  .cards-row {
    flex-direction: column;
  }
}
</style>
</head>
<body>

<div class="container-creditos">

  <!-- Fila con los tres elementos en orden: Perfil → USAC → EFPEM -->
  <div class="cards-row">
    <div class="avatar-ring">
      <img src="<?= base_url('uploads/fotoperfil.png') ?>" alt="Foto de perfil">
    </div>

    <div class="card-logo">
      <img src="<?= base_url('uploads/usac_logo.png') ?>" alt="Logo USAC">
    </div>

    <div class="card-logo">
      <img src="<?= base_url('uploads/efpem_logo.png') ?>" alt="Logo EFPem">
    </div>
  </div>

  <h1 class="title">🎓 Créditos del Sistema</h1>
  <p class="subtitle">Sistema de gestión de usuarios, técnicos y visitas desarrollado como proyecto académico.</p>

  <div class="creditos">
    <h4>Desarrollado por:</h4>
    <p><strong>Erick Rodolfo Cuzco Tunche</strong></p>
    <p>Carnet: <strong>202010383</strong></p>
    <p>Profesorado de Enseñanza Media en Computación e Informática</p>
    <p><em>Todos los procesos de diseño, desarrollo, programación, pruebas y documentación fueron realizados íntegramente por el autor, teniendo el 100 % del proyecto implementado de manera individual.</em></p>
    <p class="mt-3">© <?= date('Y') ?> — Todos los derechos reservados</p>
  </div>

  <a href="javascript:history.back()" class="btn btn-volver">
    <i class="bi bi-arrow-left"></i> Volver
  </a>
</div>

<!-- Confeti -->
<script>
(function(){
  const COLORS = ['#ff4d6d','#ffd166','#06d6a0','#4cc9f0','#a78bfa','#f72585'];
  const NUM = 120;
  for (let i=0;i<NUM;i++){
    const el = document.createElement('div');
    el.className = 'confetti';
    const size = 6 + Math.random()*8;
    el.style.width = size+'px';
    el.style.height = (size*1.4)+'px';
    el.style.left = Math.random()*100 + 'vw';
    el.style.background = COLORS[i % COLORS.length];
    const dx = (Math.random()*60 - 30) + 'vw';
    el.style.setProperty('--x', dx);
    el.style.animationDuration = (6 + Math.random()*6) + 's';
    el.style.animationDelay = (Math.random()*2) + 's';
    document.body.appendChild(el);
    el.addEventListener('animationend', () => {
      el.remove();
      setTimeout(()=>document.body.appendChild(el), 300);
    });
  }
})();
</script>
</body>
</html>