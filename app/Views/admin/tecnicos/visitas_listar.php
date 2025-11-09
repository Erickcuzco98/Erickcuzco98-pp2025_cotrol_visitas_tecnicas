<?= $this->include('partials/navbar'); ?>
<div class="container mt-5">
    <h3 class="mb-4 text-success"><i class="bi bi-geo-alt"></i> Mis Visitas Técnicas</h3>
    <a href="<?= base_url('/visitas/create') ?>" class="btn btn-success mb-3"><i class="bi bi-plus-circle"></i> Nueva Visita</a>

    <table class="table table-bordered">
        <thead class="table-success">
            <tr>
                <th>ID</th><th>Cliente</th><th>Dirección</th><th>Fecha</th><th>Estado</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($visitas as $v): ?>
            <tr>
                <td><?= $v['id']; ?></td>
                <td><?= $v['cliente']; ?></td>
                <td><?= $v['direccion']; ?></td>
                <td><?= $v['fecha_visita']; ?></td>
                <td><?= ucfirst($v['estado']); ?></td>
                <td>
                    <a href="<?= base_url('/visitas/delete/'.$v['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar visita?');"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->include('partials/footer'); ?>
