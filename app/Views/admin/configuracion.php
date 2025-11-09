<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración del Sistema</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #ff6b6b, #ff8e53);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            color: #333;
        }
        .navbar {
            background-color: rgba(255,255,255,0.9);
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: bold;
            color: #dc3545 !important;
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
        .footer {
            text-align: center;
            color: #f1f1f1;
            margin-top: 40px;
        }
        .btn-back {
            background-color: #ffffff;
            color: #dc3545;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-back:hover {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">⚙️ Configuración</a>
        <div class="d-flex">
            <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-back me-2">
                <i class="bi bi-arrow-left-circle"></i> Volver al Dashboard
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
        <h1>⚙️ Configuración del Sistema</h1>
        <p class="lead">Administra opciones avanzadas del sistema y parámetros de seguridad.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card text-center p-4 bg-light">
                <i class="bi bi-person-gear fs-1 text-danger"></i>
                <h5 class="mt-3">Gestión de Roles</h5>
                <p>Define y administra los permisos de cada tipo de usuario.</p>
                <a href="#" class="btn btn-danger">Configurar</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4 bg-light">
                <i class="bi bi-shield-lock fs-1 text-danger"></i>
                <h5 class="mt-3">Seguridad</h5>
                <p>Gestiona contraseñas, accesos y reglas de autenticación.</p>
                <a href="#" class="btn btn-danger">Ver Detalles</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4 bg-light">
                <i class="bi bi-database-gear fs-1 text-danger"></i>
                <h5 class="mt-3">Respaldo de Datos</h5>
                <p>Realiza copias de seguridad y restauración del sistema.</p>
                <a href="#" class="btn btn-danger">Respaldar</a>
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
