<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Técnico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">

<div class="container">
    <h2 class="mb-4">✏ Editar Técnico</h2>

    <form action="<?= base_url('admin/tecnicos/actualizar/'.$tecnico['id']) ?>" method="post">
        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?= esc($tecnico['nombre']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Especialidad</label>
            <input type="text" name="especialidad" value="<?= esc($tecnico['especialidad']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Teléfono</label>
            <input type="text" name="telefono" value="<?= esc($tecnico['telefono']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="<?= esc($tecnico['email']) ?>" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="<?= base_url('admin/tecnicos') ?>" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

</body>
</html>
