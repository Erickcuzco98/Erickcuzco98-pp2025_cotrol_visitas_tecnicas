<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Usuario | Control de Visitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <h2 class="text-center text-primary mb-4">Registrar Nuevo Usuario</h2>
    <form action="<?= base_url('/usuarios/guardar') ?>" method="post" class="mx-auto" style="max-width:500px;">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Rol</label>
            <select name="rol" class="form-select" required>
                <option value="administrador">Administrador</option>
                <option value="técnico">Técnico</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary w-100">Guardar</button>
        <a href="<?= base_url('/usuarios') ?>" class="btn btn-secondary w-100 mt-2">Cancelar</a>
    </form>
</body>
</html>