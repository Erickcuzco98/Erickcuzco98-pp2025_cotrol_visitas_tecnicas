<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Visitas | Control de Visitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <h2 class="text-center text-primary mb-4">Visitas Asignadas</h2>
    <a href="<?= base_url('/visitas/crear') ?>" class="btn btn-success mb-3">+ Nueva Visita</a>
    <a href="<?= base_url('/dashboard') ?>" class="btn btn-secondary mb-3">Volver</a>

    <table class="table table-bordered table-striped">
        <thead class="table-info">
            <tr>
                <th>Comercio</th>
                <th>Dirección</th>
                <th>Zona</th>
                <th>Estado</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($visitas as $v): ?>
            <tr>
                <td><?= $v['comercio'] ?></td>
                <td><?= $v['direccion'] ?></td>
                <td><?= $v['zona'] ?></td>
                <td>
                    <?php if($v['estado'] == 'pendiente'): ?>
                        <span class="badge bg-warning text-dark">Pendiente</span>
                    <?php else: ?>
                        <span class="badge bg-success">Realizada</span>
                    <?php endif; ?>
                </td>
                <td><?= $v['fecha_visita'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>