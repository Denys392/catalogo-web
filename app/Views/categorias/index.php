<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">
                    <i class="fas fa-tags me-2"></i>Gestión de Categorías
                </h2>
                <?php if (tiene_permiso('categoria.crear')): ?>
                <a href="<?= base_url('user/categorias/crear') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Nueva Categoría
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Alertas -->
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

    <!-- Tabla de categorías -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="8%">ID</th>
                            <th width="10%">Imagen</th>
                            <th width="27%">Nombre</th>
                            <th width="30%">Slug</th>
                            <th width="10%" class="text-center">Tipo</th>
                            <th width="15%" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($categorias)): ?>
                            <?php 
                            $categoriasProtegidas = [1, 2, 3];
                            foreach ($categorias as $categoria): 
                                $esProtegida = in_array($categoria['id'], $categoriasProtegidas);
                            ?>
                                <tr>
                                    <td><strong>#<?= $categoria['id'] ?></strong></td>
                                    <td>
                                        <?php if (!empty($categoria['image_categoria'])): ?>
                                            <img src="<?= base_url('uploads/categorias/' . $categoria['image_categoria']) ?>" 
                                                 alt="<?= esc($categoria['nombre']) ?>"
                                                 class="categoria-imagen-mini"
                                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                        <?php else: ?>
                                            <div class="categoria-sin-imagen" style="width: 50px; height: 50px; background: #e9ecef; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= esc($categoria['nombre']) ?>
                                        <?php if ($esProtegida): ?>
                                            <span class="badge bg-info ms-2">
                                                <i class="fas fa-shield-alt me-1"></i>Sistema
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <code><?= esc($categoria['slug']) ?></code>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($esProtegida): ?>
                                            <span class="badge bg-secondary">Protegida</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Personalizada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($esProtegida): ?>
                                            <span class="text-muted" data-bs-toggle="tooltip" title="Categoría del sistema">
                                                <i class="fas fa-lock"></i>
                                            </span>
                                        <?php else: ?>
                                            <?php if (tiene_permiso('categoria.editar')): ?>
                                                <a href="<?= base_url('user/categorias/editar/' . $categoria['id']) ?>" 
                                                   class="btn btn-sm btn-warning me-1"
                                                   data-bs-toggle="tooltip" 
                                                   title="Editar categoría">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if (tiene_permiso('categoria.eliminar')): ?>
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger btn-eliminar" 
                                                        data-id="<?= $categoria['id'] ?>"
                                                        data-nombre="<?= esc($categoria['nombre']) ?>"
                                                        data-bs-toggle="tooltip" 
                                                        title="Eliminar categoría">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                    <p class="mb-0">No hay categorías registradas</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Script para eliminar -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Manejar eliminación
    document.querySelectorAll('.btn-eliminar').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const nombre = this.dataset.nombre;
            
            Swal.fire({
                title: '¿Eliminar categoría?',
                html: `¿Estás seguro de eliminar la categoría <strong>${nombre}</strong>?<br><small class="text-muted">Esta acción no se puede deshacer.</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`<?= base_url('user/categorias/eliminar') ?>/${id}`, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: '¡Eliminada!',
                                text: data.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: data.message,
                                icon: 'error'
                            });
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            title: 'Error',
                            text: 'Error al eliminar la categoría',
                            icon: 'error'
                        });
                    });
                }
            });
        });
    });
});
</script>


<?= $this->endSection() ?>