<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<!-- Breadcrumbs -->
<nav class="breadcrumbs">
    <a href="<?= base_url('user/dashboard') ?>">Inicio</a>
    <span class="separator">/</span>
    <a href="<?= base_url('user/vestidos') ?>">Vestidos</a>
    <span class="separator">/</span>
    <a href="<?= base_url('user/vestidos/editar/' .$vestido['id']) ?>">Editar</a>
    <span class="separator">/</span>
    <span>Imágenes</span>
</nav>

<!-- Page Header -->
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1><i class="fas fa-images"></i> Gestionar Imágenes</h1>
            <p class="subtitle"><?= esc($vestido['nombre']) ?> - Código: #<?= str_pad($vestido['id'], 4, '0', STR_PAD_LEFT) ?></p>
        </div>
        <a href="<?= base_url('user/vestidos/editar/' .$vestido['id']) ?>" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> Volver al Vestido
        </a>
    </div>
</div>

<!-- Instrucciones -->
<div class="card mb-4">
    <div class="card-body">
        <div style="display: flex; gap: 20px; align-items: start;">
            <i class="fas fa-info-circle" style="font-size: 24px; color: var(--info-color);"></i>
            <div>
                <h4 style="margin:  0 0 10px 0;">Instrucciones: </h4>
                <ul style="margin: 0; padding-left: 20px; color: var(--secondary-light);">
                    <li>Sube imágenes para cada color disponible</li>
                    <li>Arrastra las imágenes para cambiar su orden</li>
                    <li>La primera imagen de cada color será la principal en el catálogo</li>
                    <li>Formatos permitidos: JPG, PNG, WEBP (máx 5MB)</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Colores con Imágenes -->
<?php foreach ($vestido['colores'] as $color): ?>
<div class="card mb-4">
    <div class="card-header" style="background: linear-gradient(90deg, <?= esc($color['color_hex']) ?>22 0%, transparent 100%);">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <span class="color-preview-large" style="background-color: <?= esc($color['color_hex']) ?>"></span>
                <div>
                    <h3 style="margin: 0;"><?= esc($color['color_nombre']) ?></h3>
                    <p style="margin: 5px 0 0 0; font-size: 13px; color: var(--secondary-light);">
                        <?= count($color['imagenes']) ?> imagen(es)
                    </p>
                </div>
            </div>
            <button type="button" 
                    class="btn btn-primary btn-sm" 
                    onclick="abrirSelectorArchivos(<?= $color['vestido_color_id'] ?>)">
                <i class="fas fa-upload"></i> Subir Imágenes
            </button>
        </div>
    </div>
    <div class="card-body">
        
        <!-- Input oculto para subir archivos -->
        <input type="file" 
               id="file-input-<?= $color['vestido_color_id'] ?>" 
               class="file-input-hidden" 
               multiple 
               accept="image/jpeg,image/jpg,image/png,image/webp"
               onchange="subirImagenes(<?= $color['vestido_color_id'] ?>, this.files)">
        
        <!-- Grid de Imágenes -->
        <?php if (empty($color['imagenes'])): ?>
        <div class="empty-images" id="empty-<?= $color['vestido_color_id'] ?>">
            <i class="fas fa-image"></i>
            <p>No hay imágenes para este color</p>
            <button type="button" 
                    class="btn btn-primary" 
                    onclick="abrirSelectorArchivos(<?= $color['vestido_color_id'] ?>)">
                <i class="fas fa-upload"></i> Subir Primera Imagen
            </button>
        </div>
        <?php else: ?>
        <div class="imagenes-grid sortable" id="grid-<?= $color['vestido_color_id'] ?>" data-vestido-color-id="<?= $color['vestido_color_id'] ?>">
            <?php foreach ($color['imagenes'] as $index => $img): ?>
            <div class="imagen-item" data-imagen-id="<?= $img['id'] ?>">
                <div class="imagen-wrapper">
                    <img src="<?= base_url('uploads/vestidos/' .$img['ruta']) ?>" alt="Imagen <?= $index + 1 ?>">
                    <div class="imagen-overlay">
                        <button type="button" 
                                class="btn-icon-overlay btn-delete" 
                                onclick="eliminarImagen(<?= $img['id'] ?>, <?= $color['vestido_color_id'] ?>)"
                                title="Eliminar">
                            <i class="fas fa-trash"></i>
                        </button>
                        <button type="button" 
                                class="btn-icon-overlay btn-view" 
                                onclick="verImagenCompleta('<?= base_url('uploads/vestidos/' .$img['ruta']) ?>')"
                                title="Ver completa">
                            <i class="fas fa-search-plus"></i>
                        </button>
                    </div>
                    <?php if ($index === 0): ?>
                    <div class="imagen-badge">
                        <i class="fas fa-star"></i> Principal
                    </div>
                    <?php endif; ?>
                    <div class="imagen-orden">
                        <i class="fas fa-grip-vertical"></i>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>

<!-- Modal para ver imagen completa -->
<div id="modal-imagen" class="modal-imagen" onclick="cerrarModal()">
    <span class="modal-close">&times;</span>
    <img class="modal-imagen-content" id="modal-img">
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- SortableJS para drag & drop -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<style>
/* ===== ESTILOS PARA GESTIÓN DE IMÁGENES ===== */
.color-preview-large {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.file-input-hidden {
    display: none;
}

/* Grid de imágenes */
.imagenes-grid {
    display: grid;
    grid-template-columns:  repeat(auto-fill, minmax(200px, 1fr));
    gap: 15px;
}

.imagen-item {
    cursor: move;
}

.imagen-wrapper {
    position: relative;
    aspect-ratio: 1;
    border-radius: 8px;
    overflow: hidden;
    background: #f5f5f5;
    border: 2px solid var(--border-color);
    transition: all 0.3s;
}

.imagen-wrapper:hover {
    border-color: var(--primary-color);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.imagen-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Overlay */
.imagen-overlay {
    position: absolute;
    top: 0;
    left:  0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    opacity: 0;
    transition:  opacity 0.3s;
}

.imagen-wrapper:hover .imagen-overlay {
    opacity: 1;
}

.btn-icon-overlay {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background:  white;
    color: var(--secondary-color);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.btn-icon-overlay:hover {
    transform: scale(1.1);
}

.btn-delete {
    background: var(--danger-color);
    color: white;
}

.btn-view {
    background:  var(--info-color);
    color: white;
}

/* Badge de imagen principal */
.imagen-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: var(--warning-color);
    color: var(--secondary-color);
    padding: 5px 10px;
    border-radius: 4px;
    font-size:  11px;
    font-weight:  600;
    display: flex;
    align-items: center;
    gap: 5px;
}

/* Icono de orden */
.imagen-orden {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(0,0,0,0.5);
    color: white;
    padding: 8px;
    border-radius: 4px;
    cursor: move;
}

/* Estado vacío */
.empty-images {
    text-align: center;
    padding: 60px 20px;
    color: var(--secondary-light);
}

.empty-images i {
    font-size: 64px;
    margin-bottom:  20px;
    opacity: 0.3;
}

/* Modal para ver imagen */
.modal-imagen {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.9);
    cursor: pointer;
}

.modal-imagen-content {
    margin: auto;
    display: block;
    max-width: 90%;
    max-height:  90%;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.modal-close {
    position: absolute;
    top:  20px;
    right: 35px;
    color: white;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
}

/* Efecto de arrastre */
.sortable-ghost {
    opacity: 0.4;
}

.sortable-drag {
    cursor: move;
}

/* Responsive */
@media (max-width: 768px) {
    .imagenes-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 10px;
    }
}
</style>

<script>
// Inicializar Sortable en cada grid
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.sortable').forEach(grid => {
        new Sortable(grid, {
            animation: 150,
            ghostClass: 'sortable-ghost',
            dragClass: 'sortable-drag',
            handle: '.imagen-orden',
            onEnd: function(evt) {
                actualizarOrden(evt.to.dataset.vestidoColorId, evt.to);
            }
        });
    });
});

// Abrir selector de archivos
function abrirSelectorArchivos(vestidoColorId) {
    document.getElementById('file-input-' + vestidoColorId).click();
}

// Subir imágenes
async function subirImagenes(vestidoColorId, files) {
    if (files.length === 0) return;
    
    const formData = new FormData();
    formData.append('vestido_color_id', vestidoColorId);
    
    for (let i = 0; i < files.length; i++) {
        formData.append('imagenes[]', files[i]);
    }
    
    // Mostrar loading
    const grid = document.getElementById('grid-' + vestidoColorId);
    const empty = document.getElementById('empty-' + vestidoColorId);
    
    try {
        const response = await fetch('<?= base_url('user/vestidos/subir-imagenes') ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Recargar página para mostrar nuevas imágenes
            location.reload();
        } else {
            alert('Error:  ' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al subir imágenes');
    }
}

// Eliminar imagen
async function eliminarImagen(imagenId, vestidoColorId) {
    if (!confirm('¿Estás seguro de eliminar esta imagen?')) {
        return;
    }
    
    try {
        const response = await fetch('<?= base_url('user/vestidos/eliminar-imagen') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body:  'imagen_id=' + imagenId
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Eliminar elemento del DOM
            document.querySelector(`[data-imagen-id="${imagenId}"]`).remove();
            
            // Verificar si quedan imágenes
            const grid = document.getElementById('grid-' + vestidoColorId);
            if (grid && grid.children.length === 0) {
                location.reload();
            }
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al eliminar imagen');
    }
}

// Actualizar orden
async function actualizarOrden(vestidoColorId, gridElement) {
    const imagenesIds = Array.from(gridElement.children).map(item => {
        return parseInt(item.dataset.imagenId);
    });
    
    try {
        const response = await fetch('<?= base_url('user/vestidos/actualizar-orden-imagenes') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body:  JSON.stringify(imagenesIds)
        });
        
        const data = await response.json();
        
        if (! data.success) {
            alert('Error al actualizar orden');
            location.reload();
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

// Ver imagen completa
function verImagenCompleta(url) {
    const modal = document.getElementById('modal-imagen');
    const modalImg = document.getElementById('modal-img');
    modal.style.display = 'block';
    modalImg.src = url;
}

// Cerrar modal
function cerrarModal() {
    document.getElementById('modal-imagen').style.display = 'none';
}

// Cerrar modal con ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        cerrarModal();
    }
});
</script>
<?= $this->endSection() ?>