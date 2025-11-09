<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Visita | Control de Visitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <h2 class="text-center text-primary mb-4">Registrar Nueva Visita</h2>
    <form action="<?= base_url('/visitas/guardar') ?>" method="post" class="mx-auto" style="max-width:500px;">
        <div class="mb-3">
            <label class="form-label">Comercio</label>
            <input type="text" name="comercio" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Dirección</label>
            <input type="text" name="direccion" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Zona</label>
            <input type="text" name="zona" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Guardar</button>
        <a href="<?= base_url('/visitas') ?>" class="btn btn-secondary w-100 mt-2">Cancelar</a>
    </form>
</body>
</html>