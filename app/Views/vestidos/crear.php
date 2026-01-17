<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<!-- Breadcrumbs -->
<nav class="breadcrumbs">
    <a href="<?= base_url('user/dashboard') ?>">Inicio</a>
    <span class="separator">/</span>
    <a href="<?= base_url('user/vestidos') ?>">Vestidos</a>
    <span class="separator">/</span>
    <span>Crear</span>
</nav>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="fas fa-plus-circle"></i> Crear Nuevo Vestido</h1>
    <p class="subtitle">Completa todos los campos y sube las imágenes</p>
</div>

<!-- Formulario -->
<form action="<?= base_url('user/vestidos/guardar') ?>" method="POST" enctype="multipart/form-data" id="form-crear">
    <?= csrf_field() ?>
    
    <div class="crear-layout">
        
        <!-- ===== COLUMNA IZQUIERDA: PREVIEW ===== -->
        <div class="preview-column">
            
            <!-- Preview de Imagen de Portada -->
            <div class="card sticky-card">
                <div class="card-header">
                    <h3><i class="fas fa-image"></i> Imagen de Portada</h3>
                </div>
                <div class="card-body">
                    <div class="preview-imagen-container">
                        <div class="no-imagen-preview" id="preview-portada">
                            <i class="fas fa-image"></i>
                            <p>Selecciona una imagen</p>
                        </div>
                        <img id="imagen-preview" style="display: none;">
                    </div>
                    
                    <div class="upload-portada-section">
                        <label for="imagen_portada" class="btn btn-primary btn-block">
                            <i class="fas fa-upload"></i> Seleccionar Imagen de Portada *
                        </label>
                        <input type="file" 
                               id="imagen_portada" 
                               name="imagen_portada" 
                               accept="image/*" 
                               required 
                               style="display: none;"
                               onchange="previsualizarPortada(this)">
                        <p class="text-muted small mt-2">
                            <i class="fas fa-info-circle"></i> Esta será la imagen principal del catálogo
                        </p>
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
                               value="<?= old('nombre') ?>"
                               required 
                               placeholder="Ej: Vestido Bohemio">
                        <?php if (session('errors.nombre')): ?>
                            <span class="error-text"><?= session('errors.nombre') ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <textarea id="descripcion" 
                                  name="descripcion" 
                                  class="form-control" 
                                  rows="3"
                                  placeholder="Descripción del vestido..."><?= old('descripcion') ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="categoria_id">Categoría *</label>
                        <select name="categoria_id" id="categoria_id" class="form-control" required>
                            <option value="">Selecciona una categoría</option>
                            <?php foreach ($categorias as $categoria): ?>
                            <option value="<?= $categoria['id'] ?>" <?= old('categoria_id') == $categoria['id'] ? 'selected' : '' ?>>
                                <?= esc($categoria['nombre']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (session('errors.categoria_id')): ?>
                            <span class="error-text"><?= session('errors.categoria_id') ?></span>
                        <?php endif; ?>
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
                                       <?= is_array(old('colores')) && in_array($color['id'], old('colores')) ? 'checked' : '' ?>
                                       onchange="actualizarSeccionesImagenes()">
                                <span class="color-dot" 
                                      style="background-color: <?= esc($color['hex']) ?>" 
                                      title="<?= esc($color['nombre']) ?>"></span>
                                <span class="color-name-mini"><?= esc($color['nombre']) ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <?php if (session('errors.colores')): ?>
                            <span class="error-text"><?= session('errors.colores') ?></span>
                        <?php endif; ?>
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
                                       <?= is_array(old('tallas')) && in_array($talla['id'], old('tallas')) ? 'checked' : '' ?>>
                                <span class="talla-label"><?= esc($talla['nombre']) ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                        <?php if (session('errors.tallas')): ?>
                            <span class="error-text"><?= session('errors.tallas') ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Imágenes por Color -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-images"></i> Imágenes por Color</h3>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        <i class="fas fa-info-circle"></i> 
                        Selecciona los colores arriba para poder subir imágenes para cada uno.
                    </p>
                    
                    <div id="imagenes-por-color-container">
                        <div class="empty-color-message">
                            <i class="fas fa-palette"></i>
                            <p>Selecciona al menos un color para subir imágenes</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Botones de Acción -->
            <div class="card">
                <div class="card-body">
                    <div class="action-buttons">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Crear Vestido
                        </button>
                        <a href="<?= base_url('user/vestidos') ?>" class="btn btn-outline">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </div>
            </div>
            
        </div>
        
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<style>
/* ===== LAYOUT ===== */
.crear-layout {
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
    border-radius: 8px;
    overflow: hidden;
    border: 2px dashed var(--border-color);
    margin-bottom: 15px;
}

.preview-imagen-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.no-imagen-preview {
    text-align: center;
    color: var(--secondary-light);
}

.no-imagen-preview i {
    font-size: 48px;
    margin-bottom: 10px;
    opacity: 0.3;
}

.upload-portada-section {
    text-align: center;
}

/* ===== FORM COLUMN ===== */
.form-column {
    min-width: 0;
}

.card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    margin-bottom: 20px;
}

.card-header {
    padding: 20px;
    border-bottom: 1px solid var(--border-color);
}

.card-header h3 {
    margin: 0;
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-body {
    padding: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: var(--text-dark);
}

.form-control {
    width: 100%;
    padding: 10px 15px;
    border: 1px solid var(--border-color);
    border-radius: 6px;
    font-size: 14px;
    transition: all 0.3s;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(156, 39, 176, 0.1);
}

/* ===== COLORES ===== */
.color-selection-simple {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 10px;
}

.color-chip {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px;
    border: 2px solid var(--border-color);
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
    background: white;
}

.color-chip:hover {
    border-color: var(--primary-color);
    background: var(--bg-light);
    transform: translateY(-2px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.color-chip input:checked + .color-dot {
    box-shadow: 0 0 0 3px var(--primary-color);
}

.color-chip input:checked ~ .color-name-mini {
    font-weight: 600;
    color: var(--primary-color);
}

.color-chip input {
    display: none;
}

.color-dot {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 0 0 2px var(--border-color), 0 2px 8px rgba(0,0,0,0.2);
    transition: all 0.3s;
    flex-shrink: 0;
}

.color-name-mini {
    font-size: 13px;
    flex: 1;
}

/* ===== TALLAS ===== */
.talla-selection-simple {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.talla-chip {
    cursor: pointer;
}

.talla-chip input {
    display: none;
}

.talla-label {
    display: inline-block;
    padding: 8px 16px;
    border: 2px solid var(--border-color);
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.3s;
}

.talla-chip input:checked ~ .talla-label {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.talla-chip:hover .talla-label {
    border-color: var(--primary-color);
}

/* ===== IMÁGENES POR COLOR ===== */
.empty-color-message {
    text-align: center;
    padding: 40px 20px;
    color: var(--secondary-light);
}

.empty-color-message i {
    font-size: 48px;
    margin-bottom: 10px;
    opacity: 0.3;
}

.color-imagenes-section {
    margin-bottom: 20px;
    padding: 15px;
    background: var(--bg-light);
    border-radius: 8px;
}

.color-section-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.color-dot-inline {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 0 0 2px var(--border-color), 0 2px 8px rgba(0,0,0,0.2);
    flex-shrink: 0;
}

.color-name {
    flex: 1;
    font-weight: 500;
}

.btn-add-images-inline {
    padding: 8px 14px;
    background: var(--primary-dark);
    color: white;
    border: 2px solid var(--primary-dark);
    border-radius: 6px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-add-images-inline:hover {
    background: transparent;
    color: var(--primary-dark);
    border-color: var(--primary-dark);
}

.file-hidden {
    display: none;
}

.imagenes-preview-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
    gap: 10px;
}

.empty-images-preview {
    grid-column: 1 / -1;
    text-align: center;
    padding: 30px;
    color: var(--secondary-light);
}

.empty-images-preview i {
    font-size: 32px;
    opacity: 0.3;
    margin-bottom: 8px;
}

.preview-imagen-item {
    position: relative;
    aspect-ratio: 1;
    border-radius: 6px;
    overflow: hidden;
    border: 2px solid var(--border-color);
}

.preview-imagen-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.preview-imagen-item .btn-remove-preview {
    position: absolute;
    top: 5px;
    right: 5px;
    width: 24px;
    height: 24px;
    background: rgba(220, 53, 69, 0.9);
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    transition: all 0.3s;
}

.preview-imagen-item .btn-remove-preview:hover {
    background: #dc3545;
}

/* ===== ACTION BUTTONS ===== */
.action-buttons {
    display: flex;
    gap: 15px;
}

.btn {
    padding: 12px 24px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-primary {
    background: var(--primary-color);
    color: white;
}

.btn-primary:hover {
    background: var(--primary-dark);
}

.btn-outline {
    background: white;
    color: var(--text-dark);
    border: 2px solid var(--border-color);
}

.btn-outline:hover {
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.btn-lg {
    padding: 14px 28px;
    font-size: 16px;
}

.btn-block {
    width: 100%;
    justify-content: center;
}

.error-text {
    color: #dc3545;
    font-size: 13px;
    display: block;
    margin-top: 5px;
}

/* Responsive */
@media (max-width: 992px) {
    .crear-layout {
        grid-template-columns: 1fr;
    }
    
    .sticky-card {
        position: static;
    }
}
</style>

<script>
// Variables globales
const coloresData = <?= json_encode(array_map(function($c) {
    return [
        'id' => $c['id'],
        'nombre' => $c['nombre'],
        'hex' => $c['hex']
    ];
}, $colores)) ?>;

// Inicializar al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    // Actualizar secciones si hay colores pre-seleccionados
    actualizarSeccionesImagenes();
});

// Previsualizar imagen de portada
function previsualizarPortada(input) {
    const preview = document.getElementById('imagen-preview');
    const noPreview = document.getElementById('preview-portada');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            noPreview.style.display = 'none';
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Actualizar secciones de imágenes según colores seleccionados
function actualizarSeccionesImagenes() {
    const container = document.getElementById('imagenes-por-color-container');
    const checkboxes = document.querySelectorAll('input[name="colores[]"]:checked');
    const coloresSeleccionados = Array.from(checkboxes).map(cb => parseInt(cb.value));
    
    // Si no hay colores seleccionados, mostrar mensaje
    if (coloresSeleccionados.length === 0) {
        // Ocultar todas las secciones
        container.querySelectorAll('.color-imagenes-section').forEach(s => s.style.display = 'none');
        
        // Mostrar mensaje si no existe
        let mensaje = container.querySelector('.empty-color-message');
        if (!mensaje) {
            container.innerHTML = `
                <div class="empty-color-message">
                    <i class="fas fa-palette"></i>
                    <p>Selecciona al menos un color para subir imágenes</p>
                </div>
            ` + container.innerHTML;
        } else {
            mensaje.style.display = 'block';
        }
        return;
    }
    
    // Ocultar mensaje vacío si existe
    const mensaje = container.querySelector('.empty-color-message');
    if (mensaje) {
        mensaje.style.display = 'none';
    }
    
    // Procesar cada color seleccionado
    coloresSeleccionados.forEach(colorId => {
        let seccion = container.querySelector(`[data-color-id="${colorId}"]`);
        
        // Si la sección no existe, crearla
        if (!seccion) {
            const color = coloresData.find(c => c.id === colorId);
            if (!color) return;
            
            const seccionHTML = `
                <div class="color-imagenes-section" data-color-id="${colorId}">
                    <div class="color-section-header">
                        <span class="color-dot-inline" style="background-color: ${color.hex}"></span>
                        <span class="color-name">${color.nombre}</span>
                        <button type="button" 
                                class="btn-add-images-inline" 
                                onclick="document.getElementById('file-${colorId}').click()">
                            <i class="fas fa-upload"></i> Seleccionar Imágenes
                        </button>
                    </div>
                    
                    <input type="file" 
                           name="imagenes_color_${colorId}[]" 
                           id="file-${colorId}" 
                           class="file-hidden" 
                           multiple 
                           accept="image/*"
                           onchange="previsualizarImagenesColor(this, ${colorId})">
                    
                    <div class="imagenes-preview-grid" id="preview-grid-${colorId}">
                        <div class="empty-images-preview">
                            <i class="fas fa-image"></i>
                            <span>Sin imágenes seleccionadas</span>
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
        }
    });
}

// Previsualizar imágenes por color
function previsualizarImagenesColor(input, colorId) {
    const grid = document.getElementById('preview-grid-' + colorId);
    const newFiles = input.files;
    
    if (newFiles && newFiles.length > 0) {
        // Eliminar mensaje vacío si existe
        const emptyMsg = grid.querySelector('.empty-images-preview');
        if (emptyMsg) {
            emptyMsg.remove();
        }
        
        // ACUMULAR archivos en lugar de reemplazar
        const dt = new DataTransfer();
        const indexInicial = grid.querySelectorAll('.preview-imagen-item').length;
        
        // Agregar archivos existentes primero
        const todosLosArchivos = [];
        
        // Si ya había archivos guardados, agregarlos primero
        if (input.dataset.allFiles) {
            const archivosAnteriores = JSON.parse(input.dataset.allFiles);
            archivosAnteriores.forEach(f => todosLosArchivos.push(f));
        }
        
        // Agregar los nuevos archivos
        Array.from(newFiles).forEach(file => todosLosArchivos.push(file));
        
        // Reconstruir DataTransfer con TODOS los archivos
        todosLosArchivos.forEach(file => {
            dt.items.add(file);
        });
        
        // Actualizar el input con todos los archivos acumulados
        input.files = dt.files;
        
        // Guardar referencia de archivos
        input.dataset.allFiles = JSON.stringify(todosLosArchivos.map((f, i) => ({
            name: f.name,
            size: f.size,
            type: f.type,
            index: i
        })));
        
        // Agregar previsualizaciones SOLO de los archivos NUEVOS
        Array.from(newFiles).forEach((file, idx) => {
            const reader = new FileReader();
            const fileIndex = indexInicial + idx;
            
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'preview-imagen-item';
                div.dataset.fileIndex = fileIndex;
                div.innerHTML = `
                    <img src="${e.target.result}" alt="Preview ${fileIndex + 1}">
                    <button type="button" class="btn-remove-preview" onclick="eliminarPreview(${colorId}, ${fileIndex})">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                grid.appendChild(div);
            };
            
            reader.readAsDataURL(file);
        });
        
        console.log('Total de archivos acumulados para color ' + colorId + ':', input.files.length);
    } else {
        grid.innerHTML = `
            <div class="empty-images-preview">
                <i class="fas fa-image"></i>
                <span>Sin imágenes seleccionadas</span>
            </div>
        `;
    }
}

// Eliminar preview
function eliminarPreview(colorId, fileIndex) {
    const input = document.getElementById('file-' + colorId);
    const grid = document.getElementById('preview-grid-' + colorId);
    
    // Obtener el elemento visual a eliminar
    const items = Array.from(grid.querySelectorAll('.preview-imagen-item'));
    const itemToRemove = items.find(item => parseInt(item.dataset.fileIndex) === fileIndex);
    
    if (!itemToRemove) return;
    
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
        
        console.log('Eliminado archivo en índice', fileIndex, 'Archivos restantes:', input.files.length);
        
        // Eliminar el preview visual
        itemToRemove.remove();
        
        // Si no quedan archivos, mostrar mensaje
        if (input.files.length === 0) {
            grid.innerHTML = `
                <div class="empty-images-preview">
                    <i class="fas fa-image"></i>
                    <span>Sin imágenes seleccionadas</span>
                </div>
            `;
        } else {
            // Reindexar los elementos restantes
            grid.querySelectorAll('.preview-imagen-item').forEach((item, newIndex) => {
                item.dataset.fileIndex = newIndex;
                const btn = item.querySelector('.btn-remove-preview');
                if (btn) {
                    btn.setAttribute('onclick', `eliminarPreview(${colorId}, ${newIndex})`);
                }
            });
        }
    }
}

// Validar formulario antes de enviar
document.getElementById('form-crear').addEventListener('submit', function(e) {
    const colores = document.querySelectorAll('input[name="colores[]"]:checked');
    const tallas = document.querySelectorAll('input[name="tallas[]"]:checked');
    const imagenPortada = document.getElementById('imagen_portada').files.length;
    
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
    
    if (imagenPortada === 0) {
        e.preventDefault();
        alert('Debes seleccionar una imagen de portada');
        return false;
    }
});
</script>
<?= $this->endSection() ?>
