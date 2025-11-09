<?= $this->include('tecnico/includes/header') ?>

<div class="container my-5 text-white">
    <div class="welcome-box text-center mb-4">
        <h2><i class="bi bi-headset"></i> Soporte Técnico</h2>
    </div>

    <div class="bg-white text-dark p-4 rounded shadow-sm">
        <p>¿Tienes algún problema o necesitas ayuda?</p>
        <form>
            <div class="mb-3">
                <label>Mensaje</label>
                <textarea class="form-control" rows="4" placeholder="Describe tu problema..." required></textarea>
            </div>
            <button class="btn btn-primary">Enviar Mensaje</button>
            <a href="<?= base_url('tecnico') ?>" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?= $this->include('tecnico/includes/footer') ?>
