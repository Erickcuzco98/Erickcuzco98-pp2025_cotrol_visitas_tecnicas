<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema | Control de Visitas Técnicas</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }

        .login-card {
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            padding: 2.5rem;
            width: 100%;
            max-width: 400px;
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-card h3 {
            color: #2a5298;
            font-weight: 600;
        }

        .btn-primary {
            background-color: #2a5298;
            border-color: #2a5298;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #1e3c72;
            border-color: #1e3c72;
        }

        .form-control:focus {
            border-color: #2a5298;
            box-shadow: 0 0 0 0.2rem rgba(42, 82, 152, 0.25);
        }

        .icon {
            font-size: 3rem;
            color: #2a5298;
        }

        .footer {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.85rem;
            color: #666;
        }

        .creditos-link {
            display: block;
            margin-top: 1.5rem;
            color: #2a5298;
            font-weight: 500;
            text-decoration: none;
        }

        .creditos-link:hover {
            text-decoration: underline;
            color: #1e3c72;
        }
    </style>
</head>
<body>

    <div class="login-card text-center">
        <i class="bi bi-shield-lock-fill icon mb-3"></i>
        <h3 class="mb-3">Control de Visitas Técnicas</h3>
        <p class="text-muted mb-4">Inicia sesión con tus credenciales</p>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('/login/authenticate') ?>" method="post">
            <div class="mb-3 text-start">
                <label for="email" class="form-label fw-semibold"><i class="bi bi-envelope"></i> Correo electrónico</label>
                <input type="email" name="email" class="form-control" id="email" placeholder="ejemplo@correo.com" required>
            </div>

            <div class="mb-3 text-start">
                <label for="password" class="form-label fw-semibold"><i class="bi bi-lock"></i> Contraseña</label>
                <input type="password" name="password" class="form-control" id="password" placeholder="********" required>
            </div>

            <div class="mb-4 text-start">
                <label for="rol" class="form-label fw-semibold"><i class="bi bi-person-badge"></i> Tipo de usuario</label>
                <select name="rol" id="rol" class="form-select" required>
                    <option value="" disabled selected>Seleccione su rol</option>
                    <option value="administrador">Administrador</option>
                    <option value="tecnico">Técnico</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
            </button>
        </form>

        <a href="<?= base_url('creditos') ?>" class="creditos-link">
            ⭐ Créditos del Sistema
        </a>

        <div class="footer mt-4">
            <p>© 2025 Sistema de Control de Visitas Técnicas<br>
            <small>Desarrollado por Erick Cuzco</small></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
