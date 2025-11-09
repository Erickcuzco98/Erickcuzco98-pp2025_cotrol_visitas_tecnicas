<?= $this->include('tecnico/includes/header') ?>

<div class="container my-5 text-white">
    <div class="welcome-box text-center mb-4">
        <h2><i class="bi bi-file-earmark-text"></i> Reportes</h2>
    </div>

    <div class="bg-white text-dark p-4 rounded shadow-sm">
        <form>
            <div class="mb-3">
                <label>Descripción del trabajo realizado</label>
                <textarea class="form-control" rows="4" required></textarea>
            </div>
            <div class="mb-3">
                <label>Fecha del trabajo</label>
                <input type="date" class="form-control" required>
            </div>
            <button class="btn btn-success">Enviar Reporte</button>
            <a href="<?= base_url('tecnico') ?>" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?= $this->include('tecnico/includes/footer') ?>
