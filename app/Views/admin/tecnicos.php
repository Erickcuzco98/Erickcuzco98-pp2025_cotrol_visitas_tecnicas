<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Técnicos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">👷 Gestión de Técnicos</h2>

    <div class="mb-3 text-end">
        <a href="<?= base_url('admin') ?>" class="btn btn-secondary">← Regresar al Dashboard</a>
        <a href="<?= base_url('tecnicos/crear') ?>" class="btn btn-primary">➕ Nuevo Técnico</a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <table class="table table-striped table-hover shadow-sm">
        <thead class="table-dark text-center">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Especialidad</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody class="text-center">
            <?php foreach ($tecnicos as $t): ?>
                <tr>
                    <td><?= $t['id'] ?></td>
                    <td><?= $t['nombre'] ?></td>
                    <td><?= $t['especialidad'] ?></td>
                    <td><?= $t['telefono'] ?></td>
                    <td><?= $t['email'] ?></td>
                    <td>
                        <a href="<?= base_url('tecnicos/editar/'.$t['id']) ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="<?= base_url('tecnicos/eliminar/'.$t['id']) ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('¿Deseas eliminar este técnico?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
