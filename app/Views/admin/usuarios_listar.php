<?= $this->include('partials/navbar'); ?>
<div class="container mt-5">
    <h3 class="mb-4 text-primary"><i class="bi bi-people-fill"></i> Gestión de Usuarios</h3>
    <a href="<?= base_url('/usuarios/create') ?>" class="btn btn-primary mb-3"><i class="bi bi-person-plus"></i> Nuevo Usuario</a>

    <table class="table table-bordered table-hover">
        <thead class="table-primary">
            <tr>
                <th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($usuarios as $u): ?>
            <tr>
                <td><?= $u['id']; ?></td>
                <td><?= $u['nombre']; ?></td>
                <td><?= $u['email']; ?></td>
                <td><?= ucfirst($u['rol']); ?></td>
                <td>
                    <a href="<?= base_url('/usuarios/edit/'.$u['id']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                    <a href="<?= base_url('/usuarios/delete/'.$u['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar usuario?');"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->include('partials/footer'); ?>
