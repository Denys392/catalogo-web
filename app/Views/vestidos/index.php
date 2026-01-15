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
                   class="btn btn-sm btn-secondary"
                   title="Editar vestido">
                    Editar
                </a>
                <?php endif; ?>
                
                <?php if (tiene_permiso('vestido.cambiar_estado')): ?>
                <form action="<?= base_url('user/vestidos/cambiar-estado/' .$vestido['id']) ?>" 
                      method="POST" 
                      style="display: inline;">
                    <?= csrf_field() ?>
                    <button type="submit" 
                            class="btn btn-sm <?= $vestido['estado'] == 1 ? 'btn-warning' : 'btn-success' ?>"
                            title="<?= $vestido['estado'] == 1 ? 'Desactivar' : 'Activar' ?>">
                            <?= $vestido['estado'] == 1 ? 'Desactivar' : 'Activar' ?>
                    </button>
                </form>
                <?php endif; ?>
                
                <?php if (tiene_permiso('vestido.eliminar')): ?>
                <form action="<?= base_url('user/vestidos/eliminar/' .$vestido['id']) ?>" 
                      method="POST" 
                      style="display:  inline;"
                      onsubmit="return confirmarEliminacion('¿Estás seguro de eliminar este vestido? ')">
                    <?= csrf_field() ?>
                    <button type="submit" 
                            class="btn btn-sm btn-danger"
                            title="Eliminar vestido">
                        Eliminar
                        <i class="fas fa-trash"></i>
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

<?= $this->section('scripts') ?>
<style>
/* ============================================
   GRID DE VESTIDOS
   ============================================ */
.vestidos-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 24px;
    margin-top:  24px;
}

/* ============================================
   CARD DE VESTIDO
   ============================================ */
.vestido-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.vestido-card:hover {
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    transform: translateY(-4px);
}

/* ============================================
   IMAGEN DEL VESTIDO
   ============================================ */
.vestido-imagen {
    position: relative;
    width: 100%;
    height:  280px;
    overflow: hidden;
    background: #f8f9fa;
}

.vestido-imagen img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.vestido-card:hover .vestido-imagen img {
    transform: scale(1.05);
}

.no-imagen {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: #dee2e6;
}

.no-imagen i {
    font-size: 64px;
    margin-bottom: 12px;
}

.no-imagen p {
    margin:  0;
    font-size: 14px;
    color: #adb5bd;
}

.vestido-estado {
    position: absolute;
    top: 12px;
    right: 12px;
}

/* ============================================
   INFORMACIÓN DEL VESTIDO
   ============================================ */
.vestido-info {
    padding: 20px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    gap:  12px;
}

.vestido-nombre {
    font-size: 18px;
    font-weight:  600;
    color: #2c3e50;
    margin:  0;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.vestido-codigo {
    font-size: 13px;
    color: #6c757d;
    margin:  0;
    font-weight: 500;
}

.vestido-categoria {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
    color: #495057;
    margin: 0;
    padding: 6px 12px;
    background: #f8f9fa;
    border-radius: 6px;
    width: fit-content;
}

.vestido-categoria i {
    color: #6c757d;
}

/* ============================================
   COLORES
   ============================================ */
.vestido-colores {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.vestido-colores .label {
    font-size: 13px;
    font-weight: 600;
    color: #495057;
}

.color-palette {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.color-dot {
    width: 28px;
    height: 28px;
    border-radius:  50%;
    border: 2px solid white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
    cursor: pointer;
    transition: transform 0.2s;
}

.color-dot:hover {
    transform: scale(1.15);
}

.color-more {
    font-size: 12px;
    color: #6c757d;
    font-weight: 600;
    padding: 4px 8px;
    background: #e9ecef;
    border-radius: 12px;
}

/* ============================================
   TALLAS
   ============================================ */
.vestido-tallas {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.vestido-tallas .label {
    font-size: 13px;
    font-weight: 600;
    color:  #495057;
}

.tallas-container {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}

.badge-talla {
    padding:  6px 12px;
    font-size: 12px;
    font-weight: 600;
    background: #e7f3ff;
    color: #0066cc;
    border-radius:  6px;
}

/* ============================================
   BADGES
   ============================================ */
.badge {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-success {
    background: #d4edda;
    color:  #155724;
}

.badge-secondary {
    background:  #e2e3e5;
    color: #383d41;
}

/* ============================================
   ACCIONES
   ============================================ */
.vestido-acciones {
    padding: 16px 20px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
    display: flex;
    gap: 8px;
    justify-content: center;
}

.btn {
    padding: 8px 16px;
    border-radius: 6px;
    border: none;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-sm {
    padding: 8px 12px;
    font-size: 13px;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.btn-warning {
    background: #ffc107;
    color: #212529;
}

.btn-warning:hover {
    background: #e0a800;
    transform:  translateY(-2px);
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-success:hover {
    background: #218838;
    transform: translateY(-2px);
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-danger:hover {
    background: #c82333;
    transform: translateY(-2px);
}

.btn-primary {
    background: var(--primary-color, #007bff);
    color: white;
}

.btn-primary:hover {
    background: var(--primary-dark, #0056b3);
}

/* ============================================
   PAGINACIÓN
   ============================================ */
.pagination-wrapper {
    margin-top: 40px;
    display: flex;
    justify-content: center;
    padding-bottom: 20px;
}

.pagination {
    display: flex;
    gap: 8px;
    list-style: none;
    padding: 0;
    margin:  0;
}

.page-item {
    margin: 0;
}

.page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 42px;
    height: 42px;
    padding: 0 14px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    background: white;
    color: #495057;
    text-decoration:  none;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.2s;
    cursor: pointer;
}

.page-link:hover {
    background: #e7f3ff;
    border-color: #0066cc;
    color: #0066cc;
    transform: translateY(-2px);
}

.page-item.active .page-link {
    background: var(--primary-color, #007bff);
    border-color: var(--primary-color, #007bff);
    color: white;
    cursor: default;
}

.page-item.active .page-link:hover {
    transform: none;
}

.page-item.disabled .page-link {
    background: #f8f9fa;
    color: #adb5bd;
    cursor:  not-allowed;
    border-color: #e9ecef;
}

.page-item.disabled .page-link:hover {
    transform: none;
    background: #f8f9fa;
    border-color: #e9ecef;
}

.page-link i {
    font-size: 12px;
}

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 1200px) {
    .vestidos-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }
}

@media (max-width:  768px) {
    .vestidos-grid {
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 16px;
    }
    
    .vestido-imagen {
        height: 220px;
    }
    
    .vestido-acciones {
        flex-wrap: wrap;
    }
    
    .page-header h1 {
        font-size: 24px;
    }
}

@media (max-width:  480px) {
    .vestidos-grid {
        grid-template-columns: 1fr;
    }
    
    .page-header > div {
        flex-direction: column;
        gap: 16px;
        align-items: flex-start ! important;
    }
}
</style>

<script>
function confirmarEliminacion(mensaje) {
    return confirm(mensaje);
}
</script>
<?= $this->endSection() ?>