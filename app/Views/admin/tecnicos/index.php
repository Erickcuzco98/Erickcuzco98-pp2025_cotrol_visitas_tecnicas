<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestión de Técnicos</title>

<!-- Bootstrap & SweetAlert -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    body {
        background: #f5f7fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    .table thead {
        background: linear-gradient(45deg, #007bff, #00c6ff);
        color: white;
    }
    .search-box {
        max-width: 300px;
    }
    .btn-primary, .btn-warning, .btn-danger {
        border-radius: 8px;
    }
</style>
</head>

<body>
<div class="container mt-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary"><i class="bi bi-person-gear"></i> Gestión de Técnicos</h3>
        <div>
            <a href="<?= base_url('admin') ?>" class="btn btn-secondary me-2">
                <i class="bi bi-arrow-left-circle"></i> Volver
            </a>
            <a href="<?= base_url('admin/tecnicos/crear') ?>" class="btn btn-primary">
                <i class="bi bi-person-plus-fill"></i> Nuevo Técnico
            </a>
        </div>
    </div>

    <!-- Alertas Bootstrap -->
    <?php if (session()->getFlashdata('msg')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('msg') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Buscador -->
    <div class="mb-3">
        <input type="text" id="buscar" class="form-control search-box" placeholder="🔍 Buscar técnico...">
    </div>

    <!-- Tabla -->
    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center" id="tablaTecnicos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Especialidad</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($tecnicos)): ?>
                    <?php foreach ($tecnicos as $t): ?>
                        <tr>
                            <td><?= esc($t['id']) ?></td>
                            <td><?= esc($t['nombre']) ?></td>
                            <td><?= esc($t['especialidad']) ?></td>
                            <td><?= esc($t['telefono']) ?></td>
                            <td><?= esc($t['email']) ?></td>
                            <td><?= esc($t['fecha_registro']) ?></td>
                            <td>
                                <a href="<?= base_url('admin/tecnicos/editar/'.$t['id']) ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </a>
                                <button class="btn btn-danger btn-sm" onclick="confirmarEliminacion(<?= $t['id'] ?>, '<?= esc($t['nombre']) ?>')">
                                    <i class="bi bi-trash3"></i> Eliminar
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-muted">No hay técnicos registrados.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Buscador -->
<script>
document.getElementById("buscar").addEventListener("keyup", function() {
    let filtro = this.value.toLowerCase();
    document.querySelectorAll("#tablaTecnicos tbody tr").forEach(fila => {
        fila.style.display = fila.textContent.toLowerCase().includes(filtro) ? "" : "none";
    });
});
</script>

<!-- Confirmación SweetAlert -->
<script>
function confirmarEliminacion(id, nombre) {
    Swal.fire({
        title: "¿Eliminar técnico?",
        text: "¿Seguro que deseas eliminar a " + nombre + "?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "<?= base_url('admin/tecnicos/eliminar/') ?>" + id;
        }
    });
}
</script>

</body>
</html>
