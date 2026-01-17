<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('user/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('user/usuarios') ?>">Usuarios</a></li>
            <li class="breadcrumb-item active">Gestionar Permisos</li>
        </ol>
    </nav>

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Gestionar Permisos</h1>
            <p class="text-muted mb-0">Activa o desactiva permisos individuales de: <strong><?= esc($usuarioEditar['username']) ?></strong></p>
        </div>
        <a href="<?= base_url('user/usuarios') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-key me-2"></i>Permisos de <?= esc($usuarioEditar['username']) ?>
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('user/usuarios/actualizar-permisos/' . $usuarioEditar['id']) ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <!-- Información del usuario -->
                        <div class="alert alert-info mb-4">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <strong><i class="fas fa-user me-2"></i>Usuario:</strong> <?= esc($usuarioEditar['username']) ?>
                                </div>
                                <div class="col-md-6">
                                    <strong><i class="fas fa-envelope me-2"></i>Email:</strong> <?= esc($usuarioEditar['email']) ?>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Nota:</strong> Estos son los permisos que el usuario tiene por sus roles asignados. 
                            Puedes desactivar permisos específicos desmarcando las casillas.
                        </div>

                        <!-- Permisos agrupados -->
                        <?php if (!empty($permisosAgrupados)): ?>
                        <div class="accordion" id="accordionPermisos">
                            <?php $index = 0; ?>
                            <?php foreach ($permisosAgrupados as $categoria => $grupo): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading<?= $index ?>">
                                    <button class="accordion-button <?= $index > 0 ? 'collapsed' : '' ?>" 
                                            type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#collapse<?= $index ?>"
                                            aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>">
                                        <i class="fas fa-folder me-2"></i>
                                        <?= esc($grupo['nombre']) ?>
                                        <span class="badge bg-secondary ms-2"><?= count($grupo['permisos']) ?></span>
                                    </button>
                                </h2>
                                <div id="collapse<?= $index ?>" 
                                     class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" 
                                     data-bs-parent="#accordionPermisos">
                                    <div class="accordion-body">
                                        <div class="row">
                                            <?php foreach ($grupo['permisos'] as $permiso): ?>
                                            <div class="col-md-6 mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" 
                                                           type="checkbox" 
                                                           name="permisos[]" 
                                                           value="<?= $permiso['id'] ?>" 
                                                           id="permiso<?= $permiso['id'] ?>"
                                                           <?= $permiso['permitido'] == 1 ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="permiso<?= $permiso['id'] ?>">
                                                        <strong><?= esc($permiso['clave']) ?></strong>
                                                        <br>
                                                        <small class="text-muted"><?= esc($permiso['descripcion']) ?></small>
                                                    </label>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                        
                                        <!-- Botones de selección rápida por categoría -->
                                        <div class="mt-3 border-top pt-3">
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-primary me-2" 
                                                    onclick="seleccionarTodos('<?= $categoria ?>', true)">
                                                <i class="fas fa-check-square me-1"></i>Activar Todos
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-secondary" 
                                                    onclick="seleccionarTodos('<?= $categoria ?>', false)">
                                                <i class="fas fa-square me-1"></i>Desactivar Todos
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php $index++; ?>
                            <?php endforeach; ?>
                        </div>
                        
                        <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Este usuario no tiene permisos asignados. Primero asigna roles al usuario.
                        </div>
                        <?php endif; ?>

                        <!-- Botones -->
                        <?php if (!empty($permisosAgrupados)): ?>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-between mt-4">
                            <div>
                                <button type="button" 
                                        class="btn btn-outline-success me-2" 
                                        onclick="seleccionarTodosGlobal(true)">
                                    <i class="fas fa-check-double me-2"></i>Activar Todos
                                </button>
                                <button type="button" 
                                        class="btn btn-outline-danger" 
                                        onclick="seleccionarTodosGlobal(false)">
                                    <i class="fas fa-times me-2"></i>Desactivar Todos
                                </button>
                            </div>
                            <div>
                                <a href="<?= base_url('user/usuarios') ?>" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Cancelar
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-2"></i>Guardar Cambios
                                </button>
                            </div>
                        </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Columna derecha: Información -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>¿Cómo funciona?</h6>
                </div>
                <div class="card-body">
                    <p><strong>Gestión de Permisos:</strong></p>
                    <ul class="mb-3">
                        <li><strong>Por defecto:</strong> El usuario tiene todos los permisos de sus roles</li>
                        <li><strong>Desactivar:</strong> Desmarca un permiso para quitárselo</li>
                        <li><strong>Activar:</strong> Marca un permiso para devolverlo</li>
                    </ul>
                    
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Importante:</strong> Los cambios afectan inmediatamente el acceso del usuario.
                    </div>
                </div>
            </div>

            <!-- Resumen de estado -->
            <?php if (!empty($permisosAgrupados)): ?>
            <div class="card shadow-sm mt-3">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Resumen</h6>
                </div>
                <div class="card-body">
                    <?php 
                    $totalPermisos = 0;
                    $permisosActivos = 0;
                    foreach ($permisosAgrupados as $grupo) {
                        foreach ($grupo['permisos'] as $permiso) {
                            $totalPermisos++;
                            if ($permiso['permitido'] == 1) $permisosActivos++;
                        }
                    }
                    $permisosInactivos = $totalPermisos - $permisosActivos;
                    ?>
                    <p class="mb-2"><strong>Total de permisos:</strong> <?= $totalPermisos ?></p>
                    <p class="mb-2 text-success"><strong>Activos:</strong> <?= $permisosActivos ?></p>
                    <p class="mb-0 text-danger"><strong>Desactivados:</strong> <?= $permisosInactivos ?></p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Seleccionar/deseleccionar todos los checkboxes de una categoría
function seleccionarTodos(categoria, estado) {
    const checkboxes = document.querySelectorAll(`input[type="checkbox"][name="permisos[]"]`);
    checkboxes.forEach(checkbox => {
        const label = checkbox.parentElement;
        const permisoText = label.textContent.toLowerCase();
        if (permisoText.includes(categoria.toLowerCase())) {
            checkbox.checked = estado;
        }
    });
}

// Seleccionar/deseleccionar todos los checkboxes globalmente
function seleccionarTodosGlobal(estado) {
    const checkboxes = document.querySelectorAll(`input[type="checkbox"][name="permisos[]"]`);
    checkboxes.forEach(checkbox => {
        checkbox.checked = estado;
    });
}
</script>

<style>
.form-check-input {
    width: 1.25rem;
    height: 1.25rem;
    margin-top: 0.15rem;
}

.form-check-label {
    cursor: pointer;
}

.accordion-button:not(.collapsed) {
    background-color: #fff3cd;
    color: #000;
}
</style>

<?= $this->endSection() ?>
