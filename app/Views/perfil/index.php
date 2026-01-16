<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <!-- Encabezado -->
    <div class="mb-4">
        <h1 class="h3 mb-0">Mi Perfil</h1>
        <p class="text-muted mb-0">Gestiona tu información personal y configuración de cuenta</p>
    </div>

    <!-- Mensajes de éxito/error -->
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
        <!-- Columna izquierda: Información del perfil -->
        <div class="col-lg-4">
            <!-- Tarjeta de perfil -->
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="avatar-circle bg-primary text-white mx-auto mb-3" style="width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user fa-3x"></i>
                        </div>
                        <h4 class="mb-1"><?= esc($user['username']) ?></h4>
                        <p class="text-muted mb-0">
                            <i class="fas fa-envelope me-2"></i><?= esc($user['email']) ?>
                        </p>
                    </div>
                    
                    <hr>
                    
                    <!-- Estado de la cuenta -->
                    <div class="mb-3">
                        <small class="text-muted d-block mb-2">Estado de la Cuenta</small>
                        <?php if ($user['active'] == 1): ?>
                        <span class="badge bg-success">
                            <i class="fas fa-check-circle me-1"></i>Activa
                        </span>
                        <?php else: ?>
                        <span class="badge bg-danger">
                            <i class="fas fa-times-circle me-1"></i>Inactiva
                        </span>
                        <?php endif; ?>
                    </div>

                    <!-- Fecha de registro -->
                    <div class="text-muted small">
                        <i class="fas fa-calendar-alt me-2"></i>
                        Miembro desde 
                        <?php if (!empty($user['created_at'])): ?>
                            <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                        <?php else: ?>
                            <span class="text-muted">No disponible</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Roles del usuario -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-user-tag me-2"></i>Roles Asignados</h6>
                </div>
                <div class="card-body">
                    <?php if (!empty($roles)): ?>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($roles as $rol): ?>
                        <span class="badge bg-info text-dark px-3 py-2">
                            <i class="fas fa-shield-alt me-1"></i><?= esc($rol['nombre']) ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p class="text-muted mb-0">No tienes roles asignados</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Permisos agrupados -->

        </div>

        <!-- Columna derecha: Formularios de edición -->
        <div class="col-lg-8">
            <!-- Editar información del perfil -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i>Información Personal</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('user/perfil/actualizar') ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="username" class="form-label">
                                    Nombre de Usuario <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" 
                                           class="form-control <?= session('errors.username') ? 'is-invalid' : '' ?>" 
                                           id="username" 
                                           name="username" 
                                           value="<?= old('username', $user['username']) ?>"
                                           required>
                                    <?php if (session('errors.username')): ?>
                                    <div class="invalid-feedback"><?= session('errors.username') ?></div>
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted">Solo letras y números, 3-30 caracteres</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    Correo Electrónico <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" 
                                           class="form-control <?= session('errors.email') ? 'is-invalid' : '' ?>" 
                                           id="email" 
                                           name="email"
                                           value="<?= old('email', $user['email']) ?>"
                                           required>
                                    <?php if (session('errors.email')): ?>
                                    <div class="invalid-feedback"><?= session('errors.email') ?></div>
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted">Usado para iniciar sesión</small>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Guardar Cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Cambiar contraseña -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning">
                    <h5 class="mb-0"><i class="fas fa-lock me-2"></i>Cambiar Contraseña</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('user/perfil/cambiar-password') ?>" method="POST" id="formCambiarPassword">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label for="password_actual" class="form-label">
                                Contraseña Actual <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                                <input type="password" 
                                       class="form-control" 
                                       id="password_actual" 
                                       name="password_actual" 
                                       required>
                                <button class="btn btn-outline-secondary" 
                                        type="button" 
                                        onclick="togglePassword('password_actual')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password_nuevo" class="form-label">
                                Nueva Contraseña <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" 
                                       class="form-control" 
                                       id="password_nuevo" 
                                       name="password_nuevo" 
                                       required>
                                <button class="btn btn-outline-secondary" 
                                        type="button" 
                                        onclick="togglePassword('password_nuevo')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted">Mínimo 8 caracteres</small>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmar" class="form-label">
                                Confirmar Nueva Contraseña <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" 
                                       class="form-control" 
                                       id="password_confirmar" 
                                       name="password_confirmar" 
                                       required>
                                <button class="btn btn-outline-secondary" 
                                        type="button" 
                                        onclick="togglePassword('password_confirmar')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Recomendaciones de seguridad:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Usa al menos 8 caracteres</li>
                                <li>Incluye letras mayúsculas y minúsculas</li>
                                <li>Agrega números y símbolos especiales</li>
                                <li>No uses información personal fácil de adivinar</li>
                            </ul>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancelar
                            </button>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-key me-2"></i>Cambiar Contraseña
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Información adicional -->
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Información de la Cuenta</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong class="d-block text-muted mb-1">ID de Usuario</strong>
                            <span class="badge bg-secondary">#<?= $user['id'] ?></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong class="d-block text-muted mb-1">Último Acceso</strong>
                            <?php if (isset($user['last_active']) && $user['last_active']): ?>
                            <small><?= date('d/m/Y H:i', strtotime($user['last_active'])) ?></small>
                            <?php else: ?>
                            <small class="text-muted">No disponible</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle password visibility
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = input.parentElement.querySelector('.btn-outline-secondary i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Validar que las contraseñas coincidan antes de enviar
document.getElementById('formCambiarPassword')?.addEventListener('submit', function(e) {
    const nuevo = document.getElementById('password_nuevo').value;
    const confirmar = document.getElementById('password_confirmar').value;
    
    if (nuevo !== confirmar) {
        e.preventDefault();
        alert('Las contraseñas no coinciden');
        return false;
    }
    
    if (nuevo.length < 8) {
        e.preventDefault();
        alert('La contraseña debe tener al menos 8 caracteres');
        return false;
    }
});
</script>

<style>
.accordion-button:not(.collapsed) {
    color: #0d6efd;
    background-color: #e7f1ff;
}

.accordion-button:focus {
    box-shadow: none;
    border-color: rgba(0,0,0,.125);
}

.avatar-circle {
    box-shadow: 0 0 20px rgba(13, 110, 253, 0.3);
}

.card {
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-2px);
}
</style>

<?= $this->endSection() ?>
