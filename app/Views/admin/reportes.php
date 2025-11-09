<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - Panel del Administrador</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #007bff, #00c6ff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            min-height: 100vh;
        }
        .navbar {
            background-color: rgba(255,255,255,0.9);
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: bold;
            color: #007bff !important;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card-header {
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            font-weight: 600;
        }
        .footer {
            text-align: center;
            color: #f1f1f1;
            margin-top: 40px;
        }
        .btn-back {
            background-color: #ffffff;
            color: #007bff;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-back:hover {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">📊 Reportes</a>
        <div class="d-flex">
            <a href="<?= base_url('admin') ?>" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Regresar al Dashboard Principal
</a>

            <a href="<?= base_url('logout') ?>" class="btn btn-danger">
                <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
            </a>
        </div>
    </div>
</nav>

<!-- Contenido -->
<div class="container mt-5">
    <div class="text-center text-white mb-5">
        <h1>📈 Panel de Reportes</h1>
        <p class="lead">Visualiza estadísticas, métricas y datos de rendimiento del sistema.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-header bg-primary text-white">Usuarios Registrados</div>
                <div class="card-body text-center">
                    <i class="bi bi-people-fill fs-1 text-primary"></i>
                    <h3 class="mt-3">128</h3>
                    <p>Usuarios activos en el sistema</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-header bg-success text-white">Visitas Técnicas</div>
                <div class="card-body text-center">
                    <i class="bi bi-gear-fill fs-1 text-success"></i>
                    <h3 class="mt-3">52</h3>
                    <p>Visitas realizadas este mes</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-header bg-warning text-white">Reportes Pendientes</div>
                <div class="card-body text-center">
                    <i class="bi bi-exclamation-triangle-fill fs-1 text-warning"></i>
                    <h3 class="mt-3">7</h3>
                    <p>Reportes por revisar</p>
                </div>
            </div>
        </div>
    </div>

    <div class="footer mt-5">
        <p>© <?= date('Y') ?> Sistema de Gestión | Desarrollado por <strong>Erick Cuzco</strong></p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
