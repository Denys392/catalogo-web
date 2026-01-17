<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1><i class="fas fa-tshirt"></i> Gestión de Vestidos</h1>
            <p class="subtitle">Total: <?= $total ?> vestidos</p>
        </div>
        <?php if (tiene_permiso('vestido.crear')): ?>
        <a href="<?= base_url('user/vestidos/crear') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Vestido
        </a>
        <?php endif; ?>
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

<!-- Listado de Vestidos -->
<?php if (empty($vestidos)): ?>
    <div class="card">
        <div class="card-body text-center" style="padding: 60px 20px;">
            <i class="fas fa-tshirt" style="font-size: 64px; color: var(--border-color); margin-bottom: 20px;"></i>
            <h3>No hay vestidos registrados</h3>
            <p class="text-muted">Comienza creando tu primer vestido</p>
            <?php if (tiene_permiso('vestido.crear')): ?>
            <a href="<?= base_url('user/vestidos/crear') ?>" class="btn btn-primary mt-3">
                <i class="fas fa-plus"></i> Crear Primer Vestido
            </a>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <div class="vestidos-grid">
        <?php foreach ($vestidos as $vestido): ?>
        <div class="vestido-card">
            <div class="vestido-imagen">
                <?php if ($vestido['imagen_principal']): ?>
                    <img src="<?= base_url('uploads/vestidos/' . esc($vestido['imagen_principal'])) ?>" 
                         alt="<?= esc($vestido['nombre']) ?>">
                <?php else: ?>
                    <div class="no-imagen">
                        <i class="fas fa-image"></i>
                        <p>Sin imagen</p>
                    </div>
                <?php endif; ?>
                
                <div class="vestido-estado">
                    <?php if ($vestido['estado'] == 1): ?>
                        <span class="badge badge-success">Activo</span>
                    <?php else:  ?>
                        <span class="badge badge-secondary">Inactivo</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="vestido-info">
                <h3 class="vestido-nombre"><?= esc($vestido['nombre']) ?></h3>
                <p class="vestido-codigo">Código: #<?= str_pad($vestido['id'], 4, '0', STR_PAD_LEFT) ?></p>
                <p class="vestido-categoria">
                    <i class="fas fa-folder"></i> <?= esc($vestido['categoria']['nombre']) ?>
                </p>
                
                <?php if (! empty($vestido['colores'])): ?>
                <div class="vestido-colores">
                    <span class="label">Colores:</span>
                    <div class="color-palette">
                        <?php foreach (array_slice($vestido['colores'], 0, 5) as $color): ?>
                            <span class="color-dot" 
                                  style="background-color: <?= esc($color['hex']) ?>"
                                  title="<?= esc($color['nombre']) ?>"></span>
                        <?php endforeach; ?>
                        <?php if (count($vestido['colores']) > 5): ?>
                            <span class="color-more">+<?= count($vestido['colores']) - 5 ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($vestido['tallas'])): ?>
                <div class="vestido-tallas">
                    <span class="label">Tallas:</span>
                    <div class="tallas-container">
                        <?php foreach ($vestido['tallas'] as $talla): ?>
                            <span class="badge badge-talla"><?= esc($talla['nombre']) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="vestido-acciones">
                <?php if (tiene_permiso('vestido.editar')): ?>
                <a href="<?= base_url('user/vestidos/editar/' . $vestido['id']) ?>" 
                   class="btn btn-sm btn-primary"
                   title="Editar vestido">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <?php endif; ?>
                
                <?php if (tiene_permiso('vestido.cambiar_estado')): ?>
                <form action="<?= base_url('user/vestidos/cambiar-estado/' .$vestido['id']) ?>" 
                      method="POST" 
                      style="display: inline;">
                    <?= csrf_field() ?>
                    <button type="submit" 
                            class="btn btn-sm <?= $vestido['estado'] == 1 ? 'btn-estado-activo' : 'btn-estado-inactivo' ?>"
                            title="<?= $vestido['estado'] == 1 ? 'Desactivar' : 'Activar' ?>">
                            <i class="fas fa-<?= $vestido['estado'] == 1 ? 'toggle-on' : 'toggle-off' ?>"></i>
                            <?= $vestido['estado'] == 1 ? 'Desactivar' : 'Activar' ?>
                    </button>
                </form>
                <?php endif; ?>
                
                <?php if (tiene_permiso('vestido.eliminar')): ?>
                <form action="<?= base_url('user/vestidos/eliminar/' .$vestido['id']) ?>" 
                      method="POST" 
                      style="display:  inline;">
                    <?= csrf_field() ?>
                    <button type="button" 
                            class="btn btn-sm btn-danger btn-eliminar-vestido"
                            data-id="<?= $vestido['id'] ?>"
                            data-nombre="<?= esc($vestido['nombre']) ?>"
                            title="Eliminar vestido">
                        <i class="fas fa-trash"></i> Eliminar
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- PAGINACIÓN -->
    <?php if ($pager->getPageCount() > 1): ?>
    <div class="pagination-wrapper">
        <?= $pager->links('default', 'custom_pagination') ?>
    </div>
    <?php endif; ?>
    
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('css/vestidos.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manejar eliminación de vestidos
    document.querySelectorAll('.btn-eliminar-vestido').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            const id = this.dataset.id;
            const nombre = this.dataset.nombre;
            
            Swal.fire({
                title: '¿Eliminar vestido?',
                html: `¿Estás seguro de eliminar el vestido <strong>${nombre}</strong>?<br><small class="text-muted">Esta acción no se puede deshacer.</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
<?= $this->endSection() ?>