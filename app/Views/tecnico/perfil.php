<?= $this->include('tecnico/includes/header') ?>

<div class="container my-5 text-white">
    <div class="welcome-box text-center mb-4">
        <h2><i class="bi bi-person-badge"></i> Mi Perfil</h2>
    </div>

    <div class="bg-white text-dark p-4 rounded shadow-sm">
        <p><strong>Nombre:</strong> Juan Pérez</p>
        <p><strong>Especialidad:</strong> Electricista</p>
        <p><strong>Teléfono:</strong> 555-1234</p>
        <p><strong>Email:</strong> juanperez@example.com</p>
        <a href="<?= base_url('tecnico') ?>" class="btn btn-success mt-3">
            <i class="bi bi-arrow-left-circle"></i> Volver al panel
        </a>
    </div>
</div>

<?= $this->include('tecnico/includes/footer') ?>
