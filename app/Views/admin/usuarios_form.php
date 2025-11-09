<?= $this->include('partials/navbar'); ?>
<div class="container mt-5">
    <h3 class="mb-4 text-primary"><?= isset($usuario) ? 'Editar Usuario' : 'Nuevo Usuario'; ?></h3>

    <form method="post" action="<?= isset($usuario) ? base_url('/usuarios/update/'.$usuario['id']) : base_url('/usuarios/store') ?>">
        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= $usuario['nombre'] ?? ''; ?>" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= $usuario['email'] ?? ''; ?>" required>
        </div>
        <div class="mb-3">
            <label>Contraseña</label>
            <input type="text" name="password" class="form-control" value="<?= $usuario['password'] ?? ''; ?>" required>
        </div>
        <div class="mb-3">
            <label>Rol</label>
            <select name="rol" class="form-select" required>
                <option value="administrador" <?= (isset($usuario) && $usuario['rol']=='administrador')?'selected':''; ?>>Administrador</option>
                <option value="tecnico" <?= (isset($usuario) && $usuario['rol']=='tecnico')?'selected':''; ?>>Técnico</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="<?= base_url('/usuarios') ?>" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
<?= $this->include('partials/footer'); ?>
