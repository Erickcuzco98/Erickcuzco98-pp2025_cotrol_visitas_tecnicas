<!-- app/Views/admin/tecnicos_index.php -->
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Técnicos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="d-flex justify-content-between mb-3">
        <a href="<?= base_url('admin') ?>" class="btn btn-secondary">← Dashboard</a>
        <a href="<?= base_url('admin/tecnicos/crear') ?>" class="btn btn-primary">➕ Agregar Técnico</a>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <table class="table table-striped table-hover">
        <thead class="table-dark"><tr>
            <th>ID</th><th>Nombre</th><th>Especialidad</th><th>Teléfono</th><th>Email</th><th>Acciones</th>
        </tr></thead>
        <tbody>
        <?php if(!empty($tecnicos)): foreach($tecnicos as $t): ?>
            <tr>
                <td><?= esc($t['id']) ?></td>
                <td><?= esc($t['nombre']) ?></td>
                <td><?= esc($t['especialidad']) ?></td>
                <td><?= esc($t['telefono']) ?></td>
                <td><?= esc($t['email']) ?></td>
                <td>
                    <a href="<?= base_url('admin/tecnicos/editar/'.$t['id']) ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="<?= base_url('admin/tecnicos/eliminar/'.$t['id']) ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Eliminar técnico?')">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; else: ?>
            <tr><td colspan="6" class="text-center">No hay técnicos registrados.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
