<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <!-- Encabezado con título y botón crear -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Gestión de Colores</h1>
            <p class="text-muted mb-0">Administra los colores disponibles para los vestidos</p>
        </div>
        <?php if (tiene_permiso('color.crear')): ?>
        <a href="<?= base_url('user/colores/crear') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nuevo Color
        </a>
        <?php endif; ?>
    </div>

    <!-- Mensajes de éxito/error -->
    <?php if (session()->has('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?= session('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if (session()->has('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?= session('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Tarjeta con la tabla -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-palette me-2"></i>Colores Registrados
                <span class="badge bg-primary ms-2"><?= count($colores) ?></span>
            </h6>
        </div>
        <div class="card-body">
            <?php if (empty($colores)): ?>
            <div class="text-center py-5">
                <i class="fas fa-palette fa-3x text-muted mb-3"></i>
                <p class="text-muted">No hay colores registrados</p>
                <?php if (tiene_permiso('color.crear')): ?>
                <a href="<?= base_url('user/colores/crear') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Crear Primer Color
                </a>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="10%">ID</th>
                            <th width="40%">Nombre</th>
                            <th width="30%">Vista Previa</th>
                            <th width="20%" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($colores as $color): ?>
                        <tr>
                            <td class="fw-bold">#<?= $color['id'] ?></td>
                            <td>
                                <span class="fw-semibold"><?= esc($color['nombre']) ?></span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="color-preview" 
                                         style="width: 50px; height: 50px; border-radius: 8px; background-color: <?= esc($color['hex']) ?>; border: 2px solid #dee2e6; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                    </div>
                                    <code class="bg-light px-2 py-1 rounded"><?= esc($color['hex']) ?></code>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <?php if (tiene_permiso('color.editar')): ?>
                                    <a href="<?= base_url('user/colores/editar/' . $color['id']) ?>" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php endif; ?>

                                    
                                    <?php if (tiene_permiso('color.eliminar')): ?>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-danger" 
                                            onclick="confirmarEliminar(<?= $color['id'] ?>, '<?= esc($color['nombre']) ?>')"
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal de confirmación de eliminación -->
<div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de eliminar el color <strong id="nombreColorEliminar"></strong>?</p>
                <p class="text-danger mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Esta acción no se puede deshacer.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmarEliminar">
                    <i class="fas fa-trash me-2"></i>Eliminar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Formulario oculto para eliminar -->
<form id="formEliminar" method="POST" action="" style="display: none;">
    <?= csrf_field() ?>
</form>

<script>
let colorIdEliminar = null;

function confirmarEliminar(id, nombre) {
    colorIdEliminar = id;
    document.getElementById('nombreColorEliminar').textContent = nombre;
    const modal = new bootstrap.Modal(document.getElementById('modalEliminar'));
    modal.show();
}

document.getElementById('btnConfirmarEliminar')?.addEventListener('click', function() {
    if (colorIdEliminar) {
        const form = document.getElementById('formEliminar');
        form.action = '<?= base_url('user/colores/eliminar/') ?>' + colorIdEliminar;
        form.submit();
    }
});
</script>

<style>
.color-preview {
    transition: transform 0.2s;
}

.color-preview:hover {
    transform: scale(1.1);
}

.btn-group .btn {
    padding: 0.25rem 0.5rem;
}
</style>

<?= $this->endSection() ?>
