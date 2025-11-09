<?= $this->include('partials/navbar'); ?>
<div class="container mt-5">
    <h3 class="mb-4 text-success"><i class="bi bi-plus-circle"></i> Registrar Nueva Visita</h3>

    <form method="post" action="<?= base_url('/visitas/store') ?>">
        <div class="mb-3">
            <label>Cliente</label>
            <input type="text" name="cliente" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Dirección</label>
            <input type="text" name="direccion" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label>Fecha de visita</label>
            <input type="date" name="fecha_visita" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="<?= base_url('/visitas') ?>" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
<?= $this->include('partials/footer'); ?>