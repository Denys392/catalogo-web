<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('user/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('user/tallas') ?>">Tallas</a></li>
            <li class="breadcrumb-item active">Editar Talla</li>
        </ol>
    </nav>

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Editar Talla</h1>
            <p class="text-muted mb-0">Modifica la información de la talla</p>
        </div>
        <a href="<?= base_url('user/tallas') ?>" class="btn btn-outline-secondary">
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

    <div class="row justify-content-center">
        <!-- Formulario -->
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-ruler me-2"></i>Información de la Talla</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('user/tallas/actualizar/' . $talla['id']) ?>" method="POST" id="formEditarTalla">
                        <?= csrf_field() ?>
                        
                        <!-- Nombre de la talla -->
                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                Nombre de la Talla <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= session('errors.nombre') ? 'is-invalid' : '' ?>" 
                                   id="nombre" 
                                   name="nombre" 
                                   value="<?= old('nombre', $talla['nombre']) ?>"
                                   placeholder="Ej: XL, 42, M"
                                   maxlength="20"
                                   style="text-transform: uppercase;"
                                   required>
                            <?php if (session('errors.nombre')): ?>
                            <div class="invalid-feedback"><?= session('errors.nombre') ?></div>
                            <?php endif; ?>
                            <small class="text-muted">
                                Se convertirá automáticamente a mayúsculas. Máximo 20 caracteres.
                            </small>
                        </div>

                        <!-- Ejemplos comunes -->
                        <div class="mb-4">
                            <label class="form-label">Ejemplos de tallas comunes:</label>
                            <div class="d-flex flex-wrap gap-2">
                                <?php
                                $tallasComunes = ['XXS', 'XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL', '36', '38', '40', '42'];
                                foreach ($tallasComunes as $ejemploTalla):
                                ?>
                                <button type="button" 
                                        class="btn btn-sm btn-outline-secondary"
                                        onclick="document.getElementById('nombre').value = '<?= $ejemploTalla ?>'">
                                    <?= $ejemploTalla ?>
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="<?= base_url('user/tallas') ?>" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Información adicional -->
            <div class="card shadow-sm mt-3">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Información</h6>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Tipos de tallas:</strong></p>
                    <ul class="mb-0">
                        <li><strong>Letras:</strong> XS, S, M, L, XL, XXL, etc.</li>
                        <li><strong>Números:</strong> 36, 38, 40, 42, 44, etc.</li>
                        <li><strong>Personalizadas:</strong> Cualquier formato que necesites</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Convertir a mayúsculas automáticamente mientras escribe
document.getElementById('nombre').addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});
</script>

<?= $this->endSection() ?>
