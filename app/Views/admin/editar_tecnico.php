<!-- app/Views/admin/tecnicos_editar.php -->
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><title>Editar técnico</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>✏️ Editar Técnico</h3>

    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach(session()->getFlashdata('errors') as $err): ?>
                <div><?= $err ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/tecnicos/actualizar/'.$tecnico['id']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label>Nombre</label>
            <input name="nombre" value="<?= esc($tecnico['nombre']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Especialidad</label>
            <input name="especialidad" value="<?= esc($tecnico['especialidad']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Teléfono</label>
            <input name="telefono" value="<?= esc($tecnico['telefono']) ?>" class="form-control">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input name="email" value="<?= esc($tecnico['email']) ?>" class="form-control" type="email">
        </div>
        <div class="text-end">
            <a href="<?= base_url('admin/tecnicos') ?>" class="btn btn-secondary">Cancelar</a>
            <button class="btn btn-primary" type="submit">Actualizar</button>
        </div>
    </form>
</div>
</body>
</html>
