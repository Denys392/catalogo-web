<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('user/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('user/colores') ?>">Colores</a></li>
            <li class="breadcrumb-item active">Editar Color</li>
        </ol>
    </nav>

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Editar Color</h1>
            <p class="text-muted mb-0">Modifica la información del color</p>
        </div>
        <a href="<?= base_url('user/colores') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>

    <!-- Mensajes de error -->
    <?php if (session()->has('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        <strong>Por favor corrige los siguientes errores:</strong>
        <ul class="mb-0 mt-2">
            <?php foreach (session('errors') as $error): ?>
            <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="row">
        <!-- Formulario -->
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-palette me-2"></i>Información del Color</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('user/colores/actualizar/' . $color['id']) ?>" method="POST" id="formEditarColor">
                        <?= csrf_field() ?>
                        
                        <!-- Nombre del color -->
                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                Nombre del Color <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= session('errors.nombre') ? 'is-invalid' : '' ?>" 
                                   id="nombre" 
                                   name="nombre" 
                                   value="<?= old('nombre', $color['nombre']) ?>"
                                   placeholder="Ej: Azul Cielo"
                                   required>
                            <?php if (session('errors.nombre')): ?>
                            <div class="invalid-feedback"><?= session('errors.nombre') ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Código hexadecimal -->
                        <div class="mb-4">
                            <label for="hex" class="form-label">
                                Código Hexadecimal <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="color" 
                                       class="form-control form-control-color" 
                                       id="colorPicker" 
                                       value="<?= old('hex', $color['hex']) ?>"
                                       style="width: 60px;">
                                <input type="text" 
                                       class="form-control <?= session('errors.hex') ? 'is-invalid' : '' ?>" 
                                       id="hex" 
                                       name="hex" 
                                       value="<?= old('hex', $color['hex']) ?>"
                                       placeholder="#RRGGBB"
                                       pattern="^#[0-9A-Fa-f]{6}$"
                                       maxlength="7"
                                       required>
                                <?php if (session('errors.hex')): ?>
                                <div class="invalid-feedback"><?= session('errors.hex') ?></div>
                                <?php endif; ?>
                            </div>
                            <small class="text-muted">Formato: #RRGGBB (ejemplo: #FF5733)</small>
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="<?= base_url('user/colores') ?>" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Vista previa -->
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-eye me-2"></i>Vista Previa</h5>
                </div>
                <div class="card-body">
                    <div class="text-center p-4">
                        <div id="previewBox" 
                             class="mx-auto mb-3" 
                             style="width: 200px; height: 200px; border-radius: 16px; background-color: <?= old('hex', $color['hex']) ?>; border: 3px solid #dee2e6; box-shadow: 0 4px 12px rgba(0,0,0,0.15); transition: all 0.3s;">
                        </div>
                        <h4 id="previewNombre" class="mb-2"><?= old('nombre', $color['nombre']) ?></h4>
                        <code id="previewHex" class="fs-5"><?= old('hex', $color['hex']) ?></code>
                    </div>
                    
                    <!-- Ejemplos de uso -->
                    <div class="mt-4">
                        <h6 class="mb-3">Ejemplo de aplicación:</h6>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="p-3 rounded text-center" style="background-color: <?= old('hex', $color['hex']) ?>; color: white;">
                                    <small>Fondo</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded text-center border" style="color: <?= old('hex', $color['hex']) ?>;">
                                    <small>Texto</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Colores sugeridos -->
            <div class="card shadow-sm mt-3">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-swatchbook me-2"></i>Colores Sugeridos</h6>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <?php
                        $coloresSugeridos = [
                            ['nombre' => 'Rojo', 'hex' => '#FF0000'],
                            ['nombre' => 'Azul', 'hex' => '#0000FF'],
                            ['nombre' => 'Verde', 'hex' => '#00FF00'],
                            ['nombre' => 'Amarillo', 'hex' => '#FFFF00'],
                            ['nombre' => 'Rosa', 'hex' => '#FFC0CB'],
                            ['nombre' => 'Morado', 'hex' => '#800080'],
                            ['nombre' => 'Naranja', 'hex' => '#FFA500'],
                            ['nombre' => 'Gris', 'hex' => '#808080'],
                        ];
                        foreach ($coloresSugeridos as $sugerido):
                        ?>
                        <div class="col-3">
                            <button type="button" 
                                    class="btn w-100 p-3" 
                                    style="background-color: <?= $sugerido['hex'] ?>; border: 2px solid #dee2e6;"
                                    onclick="aplicarColor('<?= $sugerido['nombre'] ?>', '<?= $sugerido['hex'] ?>')"
                                    title="<?= $sugerido['nombre'] ?>">
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Sincronizar color picker con input hex
const colorPicker = document.getElementById('colorPicker');
const hexInput = document.getElementById('hex');
const nombreInput = document.getElementById('nombre');
const previewBox = document.getElementById('previewBox');
const previewNombre = document.getElementById('previewNombre');
const previewHex = document.getElementById('previewHex');

colorPicker.addEventListener('input', function() {
    hexInput.value = this.value.toUpperCase();
    actualizarPreview();
});

hexInput.addEventListener('input', function() {
    let valor = this.value.toUpperCase();
    if (valor.match(/^#[0-9A-F]{6}$/)) {
        colorPicker.value = valor;
        actualizarPreview();
    }
});

nombreInput.addEventListener('input', actualizarPreview);

function actualizarPreview() {
    const hex = hexInput.value;
    const nombre = nombreInput.value || 'Nombre del color';
    
    previewBox.style.backgroundColor = hex;
    previewNombre.textContent = nombre;
    previewHex.textContent = hex;
    
    // Actualizar ejemplos
    document.querySelectorAll('.p-3.rounded').forEach((el, index) => {
        if (index === 0) {
            el.style.backgroundColor = hex;
        } else {
            el.style.color = hex;
        }
    });
}

function aplicarColor(nombre, hex) {
    nombreInput.value = nombre;
    hexInput.value = hex;
    colorPicker.value = hex;
    actualizarPreview();
}
</script>

<?= $this->endSection() ?>
