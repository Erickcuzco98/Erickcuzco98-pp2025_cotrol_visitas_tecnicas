<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Visitas Asignadas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background: linear-gradient(120deg, #00b09b, #96c93d); font-family: 'Segoe UI', sans-serif; color: #333; }
.card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
.table thead { background-color: #007bff; color: white; }
.table-hover tbody tr:hover { background-color: #e9f2ff; }
.search-box { max-width: 300px; }
.badge-pendiente { background-color: #ffc107; }
.badge-proceso { background-color: #17a2b8; }
.badge-completado { background-color: #28a745; }
.alert-custom { border-radius: 10px; }
.btn-map { background-color: #198754; color: white; }
.btn-map:hover { background-color: #157347; }
.btn-update { background-color: #0d6efd; color: white; }
.btn-update:hover { background-color: #0b5ed7; }
.btn-volver {
    background-color: #6c757d;
    color: white;
    border-radius: 8px;
}
.btn-volver:hover { background-color: #5a6268; }
</style>
</head>
<body>

<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-white">📋 Mis Visitas Asignadas</h2>
        <a href="<?= base_url('tecnico') ?>" class="btn btn-volver">
            <i class="bi bi-arrow-left-circle"></i> Volver al menú
        </a>
    </div>

    <!-- Alertas -->
    <?php if (session()->getFlashdata('msg')): ?>
        <div class="alert alert-success alert-dismissible fade show alert-custom" id="alert-msg">
            <?= session()->getFlashdata('msg') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show alert-custom" id="alert-msg">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Buscador -->
    <form class="d-flex mb-3" method="get">
        <input type="text" name="buscar" class="form-control me-2 search-box" placeholder="🔍 Buscar por cliente o dirección..." value="<?= esc($busqueda ?? '') ?>">
        <button class="btn btn-light">Buscar</button>
    </form>

    <!-- Tabla -->
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Dirección</th>
                        <th>Descripción</th>
                        <th>Fecha Visita</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($visitas)): ?>
                        <?php foreach ($visitas as $v): ?>
                            <tr>
                                <td><?= esc($v['id']) ?></td>
                                <td><?= esc($v['cliente']) ?></td>
                                <td>
                                    <?= esc($v['direccion']) ?><br>
                                    <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($v['direccion']) ?>" target="_blank" class="btn btn-sm btn-map mt-1">
                                        <i class="bi bi-geo-alt-fill"></i> Ver en mapa
                                    </a>
                                </td>
                                <td><?= esc($v['descripcion']) ?></td>
                                <td><?= esc($v['fecha_visita']) ?></td>
                                <td>
                                    <?php
                                        $estado = strtolower($v['estado']);
                                        $badgeClass = $estado === 'pendiente' ? 'badge-pendiente' :
                                                     ($estado === 'en proceso' ? 'badge-proceso' : 'badge-completado');
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= ucfirst($estado) ?></span>
                                </td>
                                <td>
                                    <form action="<?= base_url('tecnico/visitas/estado/'.$v['id']) ?>" method="post" class="d-flex align-items-center justify-content-center">
                                        <select name="estado" class="form-select form-select-sm w-auto me-2">
                                            <option value="pendiente" <?= $v['estado'] == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                            <option value="en proceso" <?= $v['estado'] == 'en proceso' ? 'selected' : '' ?>>En Proceso</option>
                                            <option value="completado" <?= $v['estado'] == 'completado' ? 'selected' : '' ?>>Completado</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-update">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7">No hay visitas registradas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- 🕓 Cerrar automáticamente las alertas después de 4 segundos -->
<script>
    setTimeout(() => {
        const alert = document.getElementById('alert-msg');
        if (alert) {
            alert.classList.remove('show');
            alert.classList.add('fade');
        }
    }, 4000);
</script>

</body>
</html>
