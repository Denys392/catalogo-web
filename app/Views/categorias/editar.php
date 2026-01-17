<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0">
                <i class="fas fa-edit me-2"></i>Editar Categoría
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('user/categorias') ?>">Categorías</a></li>
                    <li class="breadcrumb-item active">Editar</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Alertas de error -->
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

    <!-- Formulario -->
    <div class="card">
        <div class="card-body">
            <form action="<?= base_url('user/categorias/actualizar/' . $categoria['id']) ?>" method="POST">
                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nombre" class="form-label">
                            Nombre de la Categoría <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?= session()->has('errors') && isset(session('errors')['nombre']) ? 'is-invalid' : '' ?>" 
                               id="nombre" 
                               name="nombre" 
                               value="<?= old('nombre', $categoria['nombre']) ?>"
                               placeholder="Ej: Vestidos de Gala"
                               required>
                        <?php if (session()->has('errors') && isset(session('errors')['nombre'])): ?>
                            <div class="invalid-feedback">
                                <?= session('errors')['nombre'] ?>
                            </div>
                        <?php endif; ?>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Nombre descriptivo de la categoría (3-100 caracteres)
                        </small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="slug" class="form-label">
                            Slug (URL amigable) <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?= session()->has('errors') && isset(session('errors')['slug']) ? 'is-invalid' : '' ?>" 
                               id="slug" 
                               name="slug" 
                               value="<?= old('slug', $categoria['slug']) ?>"
                               placeholder="Ej: vestidos-de-gala"
                               pattern="[a-z0-9\-_]+"
                               required>
                        <?php if (session()->has('errors') && isset(session('errors')['slug'])): ?>
                            <div class="invalid-feedback">
                                <?= session('errors')['slug'] ?>
                            </div>
                        <?php endif; ?>
                        <div class="form-check mt-2">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   id="mantenerSlug" 
                                   checked>
                            <label class="form-check-label" for="mantenerSlug">
                                <i class="fas fa-lock me-1"></i>
                                Mantener la url amigable actual
                            </label>
                        </div>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Solo letras minúsculas, números, guiones y guiones bajos
                        </small>
                    </div>
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Atención:</strong> Modificar el slug puede afectar enlaces existentes. Asegúrate de actualizar cualquier referencia.
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="<?= base_url('user/categorias') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Actualizar Categoría
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nombreInput = document.getElementById('nombre');
    const slugInput = document.getElementById('slug');
    const mantenerSlugCheckbox = document.getElementById('mantenerSlug');
    const originalSlug = slugInput.value;
    
    // Función para generar slug
    function generarSlug(texto) {
        return texto
            .toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '') // Eliminar acentos
            .replace(/ñ/g, 'n') // Reemplazar ñ
            .replace(/[^a-z0-9\s-]/g, '') // Solo letras, números, espacios y guiones
            .trim()
            .replace(/\s+/g, '-') // Espacios a guiones
            .replace(/-+/g, '-') // Múltiples guiones a uno solo
            .replace(/^-+|-+$/g, ''); // Eliminar guiones al inicio y final
    }
    
    // Auto-generar slug mientras se escribe el nombre (solo si NO está marcado mantener)
    nombreInput.addEventListener('input', function() {
        if (!mantenerSlugCheckbox.checked) {
            slugInput.value = generarSlug(this.value);
        }
    });
    
    // Si el usuario edita el slug manualmente, desmarcar mantener slug
    slugInput.addEventListener('input', function() {
        // Solo desmarcar si el slug es diferente al valor que tendría si se auto-generara
        const slugGenerado = generarSlug(nombreInput.value);
        if (this.value !== originalSlug && this.value !== slugGenerado) {
            mantenerSlugCheckbox.checked = false;
        }
    });
    
    // Si activan/desactivan el checkbox
    mantenerSlugCheckbox.addEventListener('change', function() {
        if (this.checked) {
            // Restaurar slug original
            slugInput.value = originalSlug;
        } else {
            // Generar slug desde el nombre actual
            if (nombreInput.value) {
                slugInput.value = generarSlug(nombreInput.value);
            }
        }
    });
});
</script>


<?= $this->endSection() ?>