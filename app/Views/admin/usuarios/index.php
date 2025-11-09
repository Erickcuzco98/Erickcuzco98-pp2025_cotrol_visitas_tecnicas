<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light p-4">

<div class="container">
    <h1 class="text-center mb-4">👥 Gestión de Usuarios</h1>

    <!-- ✅ ALERTAS -->
    <?php if (session()->getFlashdata('msg')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('msg') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-warning">
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- 🔍 BUSCADOR -->
    <form method="get" class="d-flex justify-content-between mb-3">
        <a href="<?= base_url('admin') ?>" class="btn btn-secondary">⬅ Volver</a>

        <div class="d-flex gap-2">
            <input type="text" name="buscar" id="buscar" class="form-control" placeholder="🔍 Buscar usuario..."
                   style="max-width: 250px;">
        </div>

        <a href="<?= base_url('usuarios/crear') ?>" class="btn btn-success">➕ Agregar Usuario</a>
    </form>

    <!-- 📋 TABLA -->
    <table class="table table-hover align-middle text-center" id="tablaUsuarios">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Fecha Registro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($usuarios)): ?>
                <?php foreach($usuarios as $usuario): ?>
                    <tr>
                        <td><?= esc($usuario['id']) ?></td>
                        <td><?= esc($usuario['nombre']) ?></td>
                        <td><?= esc($usuario['email']) ?></td>
                        <td><span class="badge bg-info text-dark"><?= esc($usuario['rol']) ?></span></td>
                        <td><?= esc($usuario['fecha_registro']) ?></td>
                        <td>
                            <a href="<?= base_url('usuarios/editar/'.$usuario['id']) ?>" class="btn btn-warning btn-sm">✏ Editar</a>
                            <button class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#confirmDeleteModal"
                                    data-id="<?= $usuario['id'] ?>"
                                    data-nombre="<?= esc($usuario['nombre']) ?>">
                                🗑 Eliminar
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6">No hay usuarios registrados.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- 🧱 MODAL DE CONFIRMACIÓN -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="confirmDeleteModalLabel">⚠ Confirmar eliminación</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p>¿Estás seguro de que deseas eliminar al usuario <strong id="usuarioNombre"></strong>?</p>
        <p class="text-muted">Esta acción no se puede deshacer.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <a href="#" id="btnConfirmDelete" class="btn btn-danger">Sí, eliminar</a>
      </div>
    </div>
  </div>
</div>

<!-- JS para el modal -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('confirmDeleteModal');
    modal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const userId = button.getAttribute('data-id');
        const userName = button.getAttribute('data-nombre');

        const modalName = modal.querySelector('#usuarioNombre');
        const modalLink = modal.querySelector('#btnConfirmDelete');

        modalName.textContent = userName;
        modalLink.href = '<?= base_url("usuarios/eliminar/") ?>' + userId;
    });

    // Filtro rápido
    document.getElementById("buscar").addEventListener("keyup", function() {
        let filtro = this.value.toLowerCase();
        let filas = document.querySelectorAll("#tablaUsuarios tbody tr");
        filas.forEach(fila => {
            let texto = fila.textContent.toLowerCase();
            fila.style.display = texto.includes(filtro) ? "" : "none";
        });
    });
});
</script>

</body>
</html>
