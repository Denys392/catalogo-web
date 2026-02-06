<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<!-- Breadcrumbs -->
<nav class="breadcrumbs">
    <a href="<?= base_url('user/dashboard') ?>">Inicio</a>
    <span class="separator">/</span>
    <a href="<?= base_url('user/vestidos') ?>">Vestidos</a>
    <span class="separator">/</span>
    <span>Editar</span>
</nav>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="fas fa-edit"></i> Editar Vestido</h1>
    <p class="subtitle">Código: #<?= str_pad($vestido['id'], 4, '0', STR_PAD_LEFT) ?></p>
</div>

<!-- Formulario -->
<form action="<?= base_url('user/vestidos/actualizar/' .$vestido['id']) ?>" method="POST" enctype="multipart/form-data" id="form-editar">
    <?= csrf_field() ?>
    
    <div class="editar-layout">
        
        <!-- ===== COLUMNA IZQUIERDA: PREVIEW ===== -->
        <div class="preview-column">
            
            <!-- Preview de Imagen de Portada -->
            <div class="card sticky-card">
                <div class="card-header">
                    <h3><i class="fas fa-image"></i> Imagen de Portada</h3>
                </div>
                <div class="card-body">
                    <div class="preview-imagen-container">
                        <?php if (!empty($vestido['imagen_portada_vestido'])): ?>
                            <img id="imagen-preview" 
                                 src="<?= base_url('uploads/vestidos/' . $vestido['imagen_portada_vestido']) ?>" 
                                 alt="<?= esc($vestido['nombre']) ?>">
                        <?php else: ?>
                            <div class="no-imagen-preview" id="no-imagen-preview">
                                <i class="fas fa-image"></i>
                                <p>Sin imagen de portada</p>
                            </div>
                            <img id="imagen-preview" style="display: none;">
                        <?php endif; ?>
                    </div>
                    
                    <div class="upload-portada-section">
                        <label for="imagen_portada" class="btn btn-primary btn-block btn-sm">
                            <i class="fas fa-upload"></i> Cambiar Imagen de Portada
                        </label>
                        <input type="file" 
                               id="imagen_portada" 
                               name="imagen_portada" 
                               accept="image/*" 
                               style="display: none;"
                               onchange="previsualizarPortada(this)">
                        <p class="text-muted small mt-2 text-center">
                            <i class="fas fa-info-circle"></i> Imagen principal del catálogo
                        </p>
                    </div>
                    
                    <!-- Info del Vestido -->
                    <div class="info-quick">
                        <div class="info-item">
                            <span class="label">Estado:</span>
                            <?php if ($vestido['estado'] == 1): ?>
                                <span class="badge badge-success">Activo</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Inactivo</span>
                            <?php endif; ?>
                        </div>
                        <div class="info-item">
                            <span class="label">Creado:</span>
                            <span class="value"><?= date('d/m/Y', strtotime($vestido['created_at'])) ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- ===== COLUMNA DERECHA: FORMULARIO ===== -->
        <div class="form-column">
            
            <!-- Información Básica -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-info-circle"></i> Información Básica</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="nombre">Nombre del Vestido *</label>
                        <input type="text" 
                               id="nombre" 
                               name="nombre" 
                               class="form-control" 
                               value="<?= esc($vestido['nombre']) ?>"
                               required 
                               placeholder="Ej: Vestido Bohemio">
                    </div>
                    
                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <textarea id="descripcion" 
                                  name="descripcion" 
                                  class="form-control" 
                                  rows="3"
                                  placeholder="Descripción del vestido..."><?= esc($vestido['descripcion'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="categoria_id">Categoría *</label>
                        <select name="categoria_id" id="categoria_id" class="form-control" required>
                            <option value="">Selecciona una categoría</option>
                            <?php foreach ($categorias as $categoria): ?>
                            <option value="<?= $categoria['id'] ?>" 
                                    <?= $vestido['categoria_id'] == $categoria['id'] ? 'selected' : '' ?>>
                                <?= esc($categoria['nombre']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="switch-container">
                            <input type="checkbox" 
                                   name="estado" 
                                   value="1" 
                                   <?= $vestido['estado'] == 1 ? 'checked' : '' ?>>
                            <span class="switch-slider"></span>
                            <span class="switch-label">Vestido activo y visible</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Colores y Tallas -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-palette"></i> Colores y Tallas</h3>
                </div>
                <div class="card-body">
                    <!-- Colores -->
                    <div class="form-group">
                        <label>Colores Disponibles *</label>
                        <div class="color-selection-simple">
                            <?php foreach ($colores as $color): ?>
                            <label class="color-chip">
                                <input type="checkbox" 
                                       name="colores[]" 
                                       value="<?= $color['id'] ?>"
                                       data-color-nombre="<?= esc($color['nombre']) ?>"
                                       data-color-hex="<?= esc($color['hex']) ?>"
                                       <?= in_array($color['id'], $vestido['colores_ids']) ? 'checked' : '' ?>
                                       onchange="actualizarSeccionesImagenes()">
                                <span class="color-dot" style="background-color: <?= esc($color['hex']) ?>" title="<?= esc($color['nombre']) ?>"></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Tallas -->
                    <div class="form-group">
                        <label>Tallas Disponibles *</label>
                        <div class="talla-selection-simple">
                            <?php foreach ($tallas as $talla): ?>
                            <label class="talla-chip">
                                <input type="checkbox" 
                                       name="tallas[]" 
                                       value="<?= $talla['id'] ?>"
                                       <?= in_array($talla['id'], $vestido['tallas_ids']) ? 'checked' : '' ?>>
                                <span class="talla-label"><?= esc($talla['nombre']) ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Gestión de Imágenes -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-images"></i> Imágenes del Vestido</h3>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        <i class="fas fa-info-circle"></i> 
                        Gestiona las imágenes por cada color. Puedes añadir, eliminar y reordenar.
                    </p>
                    
                    <div id="imagenes-por-color">
                        <?php foreach ($vestido['colores'] as $color): ?>
                        <div class="color-imagenes-section" data-color-id="<?= $color['color_id'] ?>">
                            <div class="color-section-header">
                                <span class="color-dot-inline" style="background-color: <?= esc($color['color_hex']) ?>"></span>
                                <span class="color-name"><?= esc($color['color_nombre']) ?></span>
                                <span class="badge badge-light"><?= count($color['imagenes']) ?> img</span>
                                <button type="button" 
                                        class="btn-add-images" 
                                        onclick="document.getElementById('file-<?= $color['color_id'] ?>').click()">
                                    <i class="fas fa-plus"></i> Añadir
                                </button>
                            </div>
                            
                            <!-- Input oculto para nuevas imágenes -->
                            <input type="file" 
                                   name="imagenes_color_<?= $color['color_id'] ?>[]"
                                   id="file-<?= $color['color_id'] ?>" 
                                   class="file-hidden" 
                                   multiple 
                                   accept="image/*"
                                   onchange="previsualizarNuevasImagenes(this, <?= $color['color_id'] ?>)">
                            
                            <div class="imagenes-mini-grid sortable" id="grid-<?= $color['color_id'] ?>" data-vestido-color-id="<?= $color['vestido_color_id'] ?>">
                                <?php if (empty($color['imagenes'])): ?>
                                <div class="empty-images-mini">
                                    <i class="fas fa-image"></i>
                                    <span>Sin imágenes</span>
                                </div>
                                <?php else: ?>
                                    <?php foreach ($color['imagenes'] as $index => $img): ?>
                                    <div class="imagen-mini-item" data-imagen-id="<?= $img['id'] ?>">
                                        <img src="<?= base_url('uploads/vestidos/' .$img['ruta']) ?>" alt="Img <?= $index + 1 ?>">
                                        <?php if ($index === 0): ?>
                                        <span class="mini-badge"><i class="fas fa-star"></i></span>
                                        <?php endif; ?>
                                        <button type="button" 
                                                class="btn-remove-mini" 
                                                onclick="marcarImagenParaEliminar(<?= $img['id'] ?>, this)"
                                                title="Eliminar">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        <div class="mini-drag-handle" title="Arrastrar para ordenar">
                                            <i class="fas fa-grip-vertical"></i>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Hidden inputs para imágenes a eliminar -->
                    <input type="hidden" name="imagenes_eliminar" id="imagenes-eliminar" value="">
                </div>
            </div>
            
            <!-- Botones de Acción -->
            <div class="card">
                <div class="card-body">
                    <div class="action-buttons">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Guardar Todos los Cambios
                        </button>
                        <a href="<?= base_url('user/vestidos') ?>" class="btn btn-outline">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                    
                    <?php if (tiene_permiso('vestido.eliminar')): ?>
                    <div class="danger-zone">
                        <button type="button" class="btn btn-danger" onclick="confirmarEliminar()">
                            <i class="fas fa-trash"></i> Eliminar Vestido Completo
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
        
    </div>
</form>

<!-- Form oculto para eliminar vestido -->
<?php if (tiene_permiso('vestido.eliminar')): ?>
<form id="form-eliminar" action="<?= base_url('user/vestidos/eliminar/' .$vestido['id']) ?>" method="POST" style="display: none;">
    <?= csrf_field() ?>
</form>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- SortableJS para drag & drop -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<style>


/* ===== LAYOUT ===== */
.editar-layout {
    display: grid;
    grid-template-columns: 380px 1fr;
    gap: 24px;
    margin-top: 20px;
}

/* ===== PREVIEW COLUMN ===== */
.preview-column {
    height: fit-content;
}

.sticky-card {
    position: sticky;
    top: 20px;
}

.preview-imagen-container {
    width: 100%;
    height: 380px;
    background: var(--bg-light);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-radius: 8px;
    margin-bottom: 16px;
    border: 2px solid var(--border-color);
}

#imagen-preview {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.no-imagen-preview {
    display: flex;
    flex-direction: column;
    align-items: center;
    color: #d1d5db;
}

.no-imagen-preview i {
    font-size: 48px;
    margin-bottom: 8px;
}

.upload-portada-section {
    margin-bottom: 16px;
}

.btn-sm {
    padding: 8px 16px;
    font-size: 13px;
}

.info-quick {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding-top: 12px;
    border-top: 1px solid var(--border-color);
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.info-item .label {
    font-size: 13px;
    color: var(--text-light);
    font-weight: 500;
}

.info-item .value {
    font-size: 14px;
    color: var(--text-color);
    font-weight: 600;
}

/* ===== CARDS ===== */
.card {
    background: white;
    border-radius: 12px;
    box-shadow:  0 1px 3px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}

.card-header {
    padding: 16px 20px;
    border-bottom:  1px solid var(--border-color);
}

.card-header h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: var(--text-color);
    display: flex;
    align-items: center;
    gap: 8px;
}

.card-header i {
    color: var(--primary-color);
}

.card-body {
    padding: 20px;
}

/* ===== FORM ELEMENTS ===== */
.form-group {
    margin-bottom:  20px;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 500;
    color: var(--text-color);
}

.form-control {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.2s;
}

.form-control:focus {
    outline: none;
    border-color: #28A745;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.15);
}

/* ===== COLORES SIMPLIFICADOS ===== */
.color-selection-simple {
    display: flex;
    flex-wrap: wrap;
    gap:  10px;
}

.color-chip {
    cursor: pointer;
    position: relative;
}

.color-chip input {
    display: none;
}

.color-chip .color-dot {
    display: block;
    width: 42px;
    height: 42px;
    border-radius:  50%;
    border: 3px solid transparent;
    box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    transition: all 0.3s;
}

.color-chip:hover .color-dot {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
}

.color-chip input:checked + .color-dot {
    border-color: #28A745;
    box-shadow: 0 0 0 2px white, 0 0 0 5px #28A745, 0 4px 12px rgba(40, 167, 69, 0.4);
    transform: scale(1.15);
}

/* ===== TALLAS SIMPLIFICADAS ===== */
.talla-selection-simple {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.talla-chip {
    cursor: pointer;
}

.talla-chip input {
    display: none;
}

.talla-chip .talla-label {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 52px;
    height: 52px;
    padding: 0 18px;
    border:  2px solid #E0E0E0;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    transition: all 0.3s;
    background: white;
}

.talla-chip:hover .talla-label {
    border-color: #28A745;
    transform: translateY(-2px);
}

.talla-chip input:checked + .talla-label {
    background: #28A745;
    border-color: #28A745;
    border-width: 3px;
    color: white;
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

/* ===== IMÁGENES POR COLOR ===== */
#imagenes-por-color {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.color-imagenes-section {
    padding: 16px;
    background: var(--bg-light);
    border-radius: 8px;
}

.color-section-header {
    display:  flex;
    align-items: center;
    gap: 10px;
    margin-bottom:  12px;
}

.color-dot-inline {
    width:  28px;
    height: 28px;
    border-radius:  50%;
    border: 3px solid white;
    box-shadow: 0 0 0 2px var(--border-color), 0 2px 8px rgba(0,0,0,0.2);
    flex-shrink: 0;
}

.color-name {
    flex:  1;
    font-size: 14px;
    font-weight: 600;
    color: var(--text-color);
}

.btn-add-images {
    padding: 8px 14px;
    border: 2px solid #28A745;
    background: #28A745;
    color: white;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s;
}

.btn-add-images:hover {
    background: #218838;
    border-color: #218838;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

.file-hidden {
    display: none;
}

/* ===== MINI GRID DE IMÁGENES ===== */
.imagenes-mini-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
    gap: 8px;
}

.empty-images-mini {
    grid-column: 1 / -1;
    text-align: center;
    padding: 20px;
    color: var(--text-light);
    font-size: 13px;
}

.empty-images-mini i {
    font-size: 32px;
    margin-bottom: 8px;
    opacity: 0.3;
}

.imagen-mini-item {
    position: relative;
    aspect-ratio: 1;
    border-radius: 8px;
    overflow: hidden;
    background: white;
    border: 2px solid var(--border-color);
    cursor: move;
    transition: all 0.2s;
}

.imagen-mini-item:hover {
    border-color: var(--primary-color);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.imagen-mini-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.mini-badge {
    position: absolute;
    top:  4px;
    left: 4px;
    background: var(--warning-color);
    color: white;
    padding: 4px 6px;
    border-radius:  4px;
    font-size: 10px;
}

.btn-remove-mini {
    position: absolute;
    top: 4px;
    right: 4px;
    width: 24px;
    height: 24px;
    border: none;
    background: var(--danger-color);
    color: white;
    border-radius: 50%;
    cursor: pointer;
    display:  none;
    align-items: center;
    justify-content: center;
    font-size: 12px;
}

.imagen-mini-item:hover .btn-remove-mini {
    display: flex;
}

.mini-drag-handle {
    position: absolute;
    bottom: 4px;
    right: 4px;
    background: rgba(0,0,0,0.6);
    color: white;
    padding: 4px;
    border-radius: 4px;
    font-size:  10px;
    cursor: move;
}

.imagen-mini-item.marcada-eliminar {
    opacity: 0.4;
    border-color: var(--danger-color);
    border-style: dashed;
}

.imagen-mini-item.nueva-imagen {
    border-color: var(--success-color);
    border-style: dashed;
}

/* ===== SWITCH TOGGLE ===== */
.switch-container {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
}

.switch-container input {
    position: absolute;
    opacity: 0;
}

.switch-slider {
    position: relative;
    width: 44px;
    height: 24px;
    background: #d1d5db;
    border-radius: 24px;
    transition: background 0.3s;
}

.switch-slider::before {
    content: '';
    position: absolute;
    width: 18px;
    height: 18px;
    border-radius:  50%;
    background: white;
    top: 3px;
    left: 3px;
    transition: transform 0.3s;
}

.switch-container input:checked + .switch-slider {
    background: var(--success-color);
}

.switch-container input:checked + .switch-slider::before {
    transform: translateX(20px);
}

.switch-label {
    font-size: 14px;
    color: var(--text-color);
}

/* ===== BADGES ===== */
.badge {
    padding: 4px 10px;
    border-radius:  6px;
    font-size: 12px;
    font-weight:  600;
}

.badge-success {
    background: #d1fae5;
    color:  #065f46;
}

.badge-secondary {
    background: #e5e7eb;
    color: #4b5563;
}

.badge-light {
    background: white;
    color: var(--text-light);
    border: 1px solid var(--border-color);
}

/* ===== BUTTONS ===== */
.action-buttons {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.btn {
    padding: 12px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s;
    text-decoration: none;
}

.btn-lg {
    padding: 14px 24px;
    font-size: 16px;
}

.btn-primary {
    background: #28A745;
    color: white;
    border: none;
}

.btn-primary:hover {
    background: #218838;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
}

.btn-outline {
    background: white;
    color: #2C2C2C;
    border: 2px solid #E0E0E0;
}

.btn-outline:hover {
    border-color: #DC3545;
    color: #DC3545;
    background: #FFF5F5;
}

.danger-zone {
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid var(--border-color);
}

.btn-danger-outline {
    background: white;
    color: var(--danger-color);
    border: 2px solid var(--danger-color);
    width: 100%;
}

.btn-danger-outline:hover {
    background: var(--danger-color);
    color: white;
}

/* ===== SORTABLE ===== */
.sortable-ghost {
    opacity: 0.4;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 1024px) {
    .editar-layout {
        grid-template-columns: 1fr;
    }
    
    .sticky-card {
        position: relative;
        top: 0;
    }
}

@media (max-width:  768px) {
    .imagenes-mini-grid {
        grid-template-columns: repeat(auto-fill, minmax(70px, 1fr));
    }
}
</style>

<script>
// Array para almacenar IDs de imágenes a eliminar
let imagenesAEliminar = [];

// Colores originales del vestido
const coloresOriginales = <?= json_encode($vestido['colores_ids']) ?>;

// Mapeo de colores para referencia
const todosLosColores = <?= json_encode(array_map(function($c) {
    return [
        'id' => $c['id'],
        'nombre' => $c['nombre'],
        'hex' => $c['hex']
    ];
}, $colores)) ?>;

// Inicializar Sortable para cada grid
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.sortable').forEach(grid => {
        new Sortable(grid, {
            animation: 150,
            ghostClass: 'sortable-ghost',
            handle: '.mini-drag-handle',
            onEnd: function(evt) {
                console.log('Orden actualizado localmente');
            }
        });
    });
});

// Actualizar secciones de imágenes dinámicamente
function actualizarSeccionesImagenes() {
    const container = document.getElementById('imagenes-por-color');
    const checkboxes = document.querySelectorAll('input[name="colores[]"]:checked');
    
    // Obtener IDs de colores actualmente seleccionados
    const coloresSeleccionados = Array.from(checkboxes).map(cb => parseInt(cb.value));
    
    // Procesar cada color seleccionado
    coloresSeleccionados.forEach(colorId => {
        let seccion = container.querySelector(`[data-color-id="${colorId}"]`);
        
        // Si la sección no existe, crearla (es un color nuevo)
        if (!seccion) {
            // Buscar el checkbox correspondiente para obtener los datos
            const checkbox = document.querySelector(`input[name="colores[]"][value="${colorId}"]`);
            if (!checkbox) return;
            
            const colorNombre = checkbox.dataset.colorNombre || 'Color';
            const colorHex = checkbox.dataset.colorHex || '#000000';
            
            const seccionHTML = `
                <div class="color-imagenes-section" data-color-id="${colorId}" data-is-new="true">
                    <div class="color-section-header">
                        <span class="color-dot-inline" style="background-color: ${colorHex}"></span>
                        <span class="color-name">${colorNombre}</span>
                        <span class="badge badge-light" style="background: #fef3c7; color: #92400e;">
                            <i class="fas fa-plus-circle"></i> Nuevo color
                        </span>
                        <button type="button" 
                                class="btn-add-images" 
                                onclick="document.getElementById('file-${colorId}').click()">
                            <i class="fas fa-plus"></i> Añadir
                        </button>
                    </div>
                    
                    <input type="file" 
                           name="imagenes_color_${colorId}[]"
                           id="file-${colorId}" 
                           class="file-hidden" 
                           multiple 
                           accept="image/*"
                           onchange="previsualizarNuevasImagenes(this, ${colorId})">
                    
                    <div class="imagenes-mini-grid" id="grid-${colorId}" data-vestido-color-id="nuevo">
                        <div class="empty-images-mini">
                            <i class="fas fa-image"></i>
                            <span>Sin imágenes - Agrega algunas para este color</span>
                        </div>
                    </div>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', seccionHTML);
            seccion = container.querySelector(`[data-color-id="${colorId}"]`);
        }
        
        // Mostrar la sección
        seccion.style.display = 'block';
    });
    
    // Ocultar secciones de colores no seleccionados (sin eliminarlas)
    container.querySelectorAll('.color-imagenes-section').forEach(seccion => {
        const colorId = parseInt(seccion.dataset.colorId);
        if (!coloresSeleccionados.includes(colorId)) {
            seccion.style.display = 'none';
            
            // Si es una sección nueva (sin imágenes guardadas), limpiar el input file
            // para que no se envíe al servidor
            if (seccion.dataset.isNew === 'true') {
                const input = seccion.querySelector('input[type="file"]');
                if (input) {
                    input.disabled = true; // Deshabilitar para que no se envíe
                }
            }
        } else {
            // Si se vuelve a seleccionar, habilitar el input
            const input = seccion.querySelector('input[type="file"]');
            if (input) {
                input.disabled = false;
            }
        }
    });
}

// Previsualizar imagen de portada
function previsualizarPortada(input) {
    const preview = document.getElementById('imagen-preview');
    const noPreview = document.getElementById('no-imagen-preview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            if (noPreview) noPreview.style.display = 'none';
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Previsualizar nuevas imágenes antes de guardar
function previsualizarNuevasImagenes(input, colorId) {
    const grid = document.getElementById('grid-' + colorId);
    const newFiles = input.files;
    
    if (!newFiles || newFiles.length === 0) return;
    
    // Eliminar mensaje de "Sin imágenes" si existe
    const emptyMsg = grid.querySelector('.empty-images-mini');
    if (emptyMsg) {
        emptyMsg.remove();
    }
    
    // ACUMULAR archivos en lugar de reemplazar
    // Obtener archivos existentes del input (si los hay)
    const dt = new DataTransfer();
    
    // Primero agregar los archivos que ya estaban
    if (input.dataset.currentFiles) {
        const existingFiles = JSON.parse(input.dataset.currentFiles);
        // Los archivos anteriores ya están en el input, solo agregamos los nuevos
    }
    
    // Calcular el índice inicial para los nuevos archivos
    const indexInicial = grid.querySelectorAll('.nueva-imagen').length;
    
    // Agregar TODOS los archivos (existentes + nuevos) al DataTransfer
    const todosLosArchivos = [];
    
    // Primero los que ya existían en el input (si input.dataset.allFiles existe)
    if (input.dataset.allFiles) {
        const archivosAnteriores = JSON.parse(input.dataset.allFiles);
        archivosAnteriores.forEach(f => todosLosArchivos.push(f));
    }
    
    // Luego los nuevos archivos seleccionados
    Array.from(newFiles).forEach(file => todosLosArchivos.push(file));
    
    // Reconstruir el DataTransfer con TODOS los archivos
    todosLosArchivos.forEach(file => {
        dt.items.add(file);
    });
    
    // Actualizar el input con todos los archivos acumulados
    input.files = dt.files;
    
    // Guardar referencia para próxima selección
    input.dataset.allFiles = JSON.stringify(todosLosArchivos.map((f, i) => ({
        name: f.name,
        size: f.size,
        type: f.type,
        index: indexInicial + i
    })));
    
    // Agregar previsualizaciones SOLO de los archivos NUEVOS
    Array.from(newFiles).forEach((file, idx) => {
        const reader = new FileReader();
        const fileIndex = indexInicial + idx;
        
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = 'imagen-mini-item nueva-imagen';
            div.dataset.isNew = 'true';
            div.dataset.fileIndex = fileIndex;
            div.innerHTML = `
                <img src="${e.target.result}" alt="Nueva imagen">
                <span class="mini-badge" style="background: #10b981;"><i class="fas fa-plus"></i> Nueva</span>
                <button type="button" 
                        class="btn-remove-mini" 
                        onclick="removerNuevaImagen(this, ${colorId})"
                        title="Quitar">
                    <i class="fas fa-times"></i>
                </button>
            `;
            grid.appendChild(div);
        };
        
        reader.readAsDataURL(file);
    });
    
    console.log('Total de archivos acumulados para color ' + colorId + ':', input.files.length);
}

// Remover nueva imagen antes de guardar
function removerNuevaImagen(btn, colorId) {
    const item = btn.closest('.imagen-mini-item');
    const grid = item.closest('.imagenes-mini-grid');
    const fileIndex = parseInt(item.dataset.fileIndex);
    
    // Reconstruir el input file sin el archivo eliminado
    const input = document.getElementById('file-' + colorId);
    if (input && input.files.length > 0) {
        const dt = new DataTransfer();
        const nuevosArchivos = [];
        
        // Reconstruir sin el archivo eliminado
        Array.from(input.files).forEach((file, i) => {
            if (i !== fileIndex) {
                dt.items.add(file);
                nuevosArchivos.push(file);
            }
        });
        
        input.files = dt.files;
        
        // Actualizar dataset
        if (nuevosArchivos.length > 0) {
            input.dataset.allFiles = JSON.stringify(nuevosArchivos.map((f, i) => ({
                name: f.name,
                size: f.size,
                type: f.type,
                index: i
            })));
        } else {
            delete input.dataset.allFiles;
        }
        
        console.log('Removida imagen en índice', fileIndex, 'Archivos restantes:', input.files.length);
    }
    
    // Eliminar el elemento visual
    item.remove();
    
    // Reindexar las imágenes nuevas restantes
    grid.querySelectorAll('.nueva-imagen').forEach((img, newIndex) => {
        img.dataset.fileIndex = newIndex;
    });
    
    // Si no quedan imágenes (ni existentes ni nuevas), mostrar mensaje
    const todasLasImagenes = grid.querySelectorAll('.imagen-mini-item');
    if (todasLasImagenes.length === 0) {
        grid.innerHTML = `
            <div class="empty-images-mini">
                <i class="fas fa-image"></i>
                <span>Sin imágenes</span>
            </div>
        `;
    }
}

// Marcar imagen existente para eliminar
function marcarImagenParaEliminar(imagenId, btn) {
    const item = btn.closest('.imagen-mini-item');
    
    if (item.classList.contains('marcada-eliminar')) {
        // Desmarcar
        item.classList.remove('marcada-eliminar');
        // Filtrar correctamente por ID numérico
        imagenesAEliminar = imagenesAEliminar.filter(id => parseInt(id) !== parseInt(imagenId));
        btn.innerHTML = '<i class="fas fa-times"></i>';
        btn.title = 'Eliminar';
        console.log('Desmarcada imagen ID:', imagenId, 'Array actual:', imagenesAEliminar);
    } else {
        // Marcar
        item.classList.add('marcada-eliminar');
        // Asegurar que el ID no esté ya en el array
        if (!imagenesAEliminar.includes(imagenId)) {
            imagenesAEliminar.push(imagenId);
        }
        btn.innerHTML = '<i class="fas fa-undo"></i>';
        btn.title = 'Deshacer';
        console.log('Marcada imagen ID:', imagenId, 'Array actual:', imagenesAEliminar);
    }
    
    // Actualizar input hidden
    document.getElementById('imagenes-eliminar').value = imagenesAEliminar.join(',');
}

// Confirmar eliminación de vestido
function confirmarEliminar() {
    if (confirm('¿Estás seguro de eliminar este vestido? Esta acción eliminará también todas sus imágenes y no se puede deshacer.')) {
        document.getElementById('form-eliminar').submit();
    }
}

// Validación antes de enviar
document.getElementById('form-editar').addEventListener('submit', function(e) {
    const colores = document.querySelectorAll('input[name="colores[]"]:checked');
    const tallas = document.querySelectorAll('input[name="tallas[]"]:checked');
    
    if (colores.length === 0) {
        e.preventDefault();
        alert('Debes seleccionar al menos un color');
        return false;
    }
    
    if (tallas.length === 0) {
        e.preventDefault();
        alert('Debes seleccionar al menos una talla');
        return false;
    }
    
    // Mostrar indicador de carga
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
});
</script>
<?= $this->endSection() ?>