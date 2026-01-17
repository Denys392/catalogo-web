<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('user/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('user/usuarios') ?>">Usuarios</a></li>
            <li class="breadcrumb-item active">Crear Usuario</li>
        </ol>
    </nav>

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Crear Nuevo Usuario</h1>
            <p class="text-muted mb-0">Registra un nuevo usuario en el sistema</p>
        </div>
        <a href="<?= base_url('user/usuarios') ?>" class="btn btn-outline-secondary">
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
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Información del Usuario</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('user/usuarios/guardar') ?>" method="POST" id="formCrearUsuario">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <!-- Username -->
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
                                           value="<?= old('username') ?>"
                                           required>
                                    <?php if (session('errors.username')): ?>
                                    <div class="invalid-feedback"><?= session('errors.username') ?></div>
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted">Solo letras y números, 3-30 caracteres</small>
                            </div>

                            <!-- Email -->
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
                                           value="<?= old('email') ?>"
                                           required>
                                    <?php if (session('errors.email')): ?>
                                    <div class="invalid-feedback"><?= session('errors.email') ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Contraseña -->
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">
                                    Contraseña <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" 
                                           class="form-control <?= session('errors.password') ? 'is-invalid' : '' ?>" 
                                           id="password" 
                                           name="password" 
                                           required>
                                    <button class="btn btn-outline-secondary" 
                                            type="button" 
                                            onclick="togglePassword('password')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <?php if (session('errors.password')): ?>
                                    <div class="invalid-feedback"><?= session('errors.password') ?></div>
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted">Mínimo 8 caracteres</small>
                            </div>

                            <!-- Confirmar contraseña -->
                            <div class="col-md-6 mb-3">
                                <label for="password_confirm" class="form-label">
                                    Confirmar Contraseña <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" 
                                           class="form-control <?= session('errors.password_confirm') ? 'is-invalid' : '' ?>" 
                                           id="password_confirm" 
                                           name="password_confirm" 
                                           required>
                                    <button class="btn btn-outline-secondary" 
                                            type="button" 
                                            onclick="togglePassword('password_confirm')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <?php if (session('errors.password_confirm')): ?>
                                    <div class="invalid-feedback"><?= session('errors.password_confirm') ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Rol (selección única) -->
                        <div class="mb-4">
                            <label class="form-label">
                                Rol del Usuario <span class="text-danger">*</span>
                            </label>
                            <?php if (!empty($roles)): ?>
                            <div class="border rounded p-3">
                                <?php foreach ($roles as $rol): ?>
                                <div class="form-check">
                                    <input class="form-check-input rol-radio" 
                                           type="radio" 
                                           name="rol" 
                                           value="<?= $rol['id'] ?>" 
                                           id="rol<?= $rol['id'] ?>"
                                           onchange="cargarPermisos()"
                                           <?= old('rol') == $rol['id'] ? 'checked' : '' ?>
                                           required>
                                    <label class="form-check-label" for="rol<?= $rol['id'] ?>">
                                        <strong><?= esc($rol['nombre']) ?></strong>
                                        <?php if (!empty($rol['descripcion'])): ?>
                                        <br><small class="text-muted"><?= esc($rol['descripcion']) ?></small>
                                        <?php endif; ?>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php if (session('errors.rol')): ?>
                            <div class="text-danger small mt-1"><?= session('errors.rol') ?></div>
                            <?php endif; ?>
                            <?php else: ?>
                            <p class="text-muted">No hay roles disponibles para asignar</p>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Permisos (se cargan dinámicamente) -->
                        <div id="seccionPermisos" style="display: none;">
                            <hr>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Gestión de Permisos:</strong> Por defecto, el usuario tendrá todos los permisos del rol seleccionado. 
                                Desmarca los permisos que quieras desactivar para este usuario específico.
                            </div>
                            
                            <label class="form-label">
                                <i class="fas fa-key me-2"></i>Permisos Disponibles
                            </label>
                            
                            <div id="loadingPermisos" class="text-center py-3">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Cargando...</span>
                                </div>
                                <p class="text-muted mt-2">Cargando permisos...</p>
                            </div>
                            
                            <div id="permisosContainer"></div>
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="<?= base_url('user/usuarios') ?>" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Crear Usuario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Columna derecha: Información -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Información</h6>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Requisitos de contraseña:</strong></p>
                    <ul class="mb-3">
                        <li>Mínimo 8 caracteres</li>
                        <li>Se recomienda usar letras, números y símbolos</li>
                    </ul>
                    
                    <p class="mb-2"><strong>Roles disponibles:</strong></p>
                    <ul class="mb-0">
                        <?php foreach ($roles as $rol): ?>
                        <li><strong><?= esc($rol['nombre']) ?>:</strong> <?= esc($rol['descripcion']) ?></li>
                        <?php endforeach; ?>
                    </ul>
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

// Cargar permisos según rol seleccionado
function cargarPermisos() {
    const rolChecked = document.querySelector('.rol-radio:checked');
    const rolesIds = rolChecked ? [rolChecked.value] : [];
    
    const seccionPermisos = document.getElementById('seccionPermisos');
    const loadingPermisos = document.getElementById('loadingPermisos');
    const permisosContainer = document.getElementById('permisosContainer');
    
    console.log('Rol seleccionado:', rolesIds); // Debug
    
    if (rolesIds.length === 0) {
        seccionPermisos.style.display = 'none';
        permisosContainer.innerHTML = '';
        return;
    }
    
    // Mostrar sección y loading
    seccionPermisos.style.display = 'block';
    loadingPermisos.style.display = 'block';
    permisosContainer.innerHTML = '';
    
    // Preparar datos para enviar
    const formData = new FormData();
    formData.append('roles', rolesIds.join(','));
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    
    console.log('Enviando petición a:', '<?= base_url('user/usuarios/obtener-permisos-roles') ?>'); // Debug
    
    // Petición AJAX
    fetch('<?= base_url('user/usuarios/obtener-permisos-roles') ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => {
        console.log('Respuesta recibida:', response.status); // Debug
        return response.json();
    })
    .then(data => {
        console.log('Datos recibidos:', data); // Debug
        loadingPermisos.style.display = 'none';
        
        if (data.error) {
            permisosContainer.innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
            return;
        }
        
        if (data.permisos && Object.keys(data.permisos).length > 0) {
            let html = '<div class="accordion mb-3" id="accordionPermisos">';
            let index = 0;
            
            for (const [categoria, grupo] of Object.entries(data.permisos)) {
                html += `
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button ${index > 0 ? 'collapsed' : ''}" 
                                    type="button" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#collapse${index}">
                                <i class="fas fa-folder me-2"></i>
                                ${grupo.nombre}
                                <span class="badge bg-secondary ms-2">${grupo.permisos.length}</span>
                            </button>
                        </h2>
                        <div id="collapse${index}" 
                             class="accordion-collapse collapse ${index === 0 ? 'show' : ''}" 
                             data-bs-parent="#accordionPermisos">
                            <div class="accordion-body">
                                <div class="row">
                `;
                
                grupo.permisos.forEach(permiso => {
                    html += `
                        <div class="col-md-6 mb-2">
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       name="permisos[]" 
                                       value="${permiso.id}" 
                                       id="permiso${permiso.id}"
                                       checked>
                                <label class="form-check-label" for="permiso${permiso.id}">
                                    <strong>${permiso.clave}</strong>
                                    <br><small class="text-muted">${permiso.descripcion}</small>
                                </label>
                            </div>
                        </div>
                    `;
                });
                
                html += `
                                </div>
                                <div class="mt-2 border-top pt-2">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-primary me-2" 
                                            onclick="toggleCategoria('${categoria}', true)">
                                        <i class="fas fa-check-square me-1"></i>Activar Todos
                                    </button>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-secondary" 
                                            onclick="toggleCategoria('${categoria}', false)">
                                        <i class="fas fa-square me-1"></i>Desactivar Todos
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                index++;
            }
            
            html += '</div>';
            
            // Botones globales
            html += `
                <div class="d-flex gap-2 mb-3">
                    <button type="button" 
                            class="btn btn-sm btn-success" 
                            onclick="toggleTodos(true)">
                        <i class="fas fa-check-double me-1"></i>Activar Todos
                    </button>
                    <button type="button" 
                            class="btn btn-sm btn-danger" 
                            onclick="toggleTodos(false)">
                        <i class="fas fa-times me-1"></i>Desactivar Todos
                    </button>
                </div>
            `;
            
            permisosContainer.innerHTML = html;
        } else {
            permisosContainer.innerHTML = '<p class="text-muted">No hay permisos disponibles para los roles seleccionados.</p>';
        }
    })
    .catch(error => {
        console.error('Error al cargar permisos:', error); // Debug detallado
        loadingPermisos.style.display = 'none';
        permisosContainer.innerHTML = `
            <div class="alert alert-danger">
                <strong>Error al cargar permisos.</strong><br>
                Por favor, abre la consola del navegador (F12) y verifica los errores.<br>
                Error: ${error.message}
            </div>
        `;
    });
}

// Toggle permisos de una categoría
function toggleCategoria(categoria, estado) {
    const checkboxes = document.querySelectorAll('input[name="permisos[]"]');
    checkboxes.forEach(cb => {
        const label = cb.parentElement.querySelector('label');
        if (label.textContent.toLowerCase().includes(categoria.toLowerCase())) {
            cb.checked = estado;
        }
    });
}

// Toggle todos los permisos
function toggleTodos(estado) {
    const checkboxes = document.querySelectorAll('input[name="permisos[]"]');
    checkboxes.forEach(cb => cb.checked = estado);
}

// Validación en frontend
document.getElementById('formCrearUsuario')?.addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const passwordConfirm = document.getElementById('password_confirm').value;
    
    if (password !== passwordConfirm) {
        e.preventDefault();
        alert('Las contraseñas no coinciden');
        return false;
    }
    
    const rolChecked = document.querySelector('input[name="rol"]:checked');
    if (!rolChecked) {
        e.preventDefault();
        alert('Debe seleccionar un rol');
        return false;
    }
});

// Cargar permisos si hay rol pre-seleccionado
document.addEventListener('DOMContentLoaded', function() {
    const rolChecked = document.querySelector('.rol-radio:checked');
    if (rolChecked) {
        cargarPermisos();
    }
});
</script>

<style>
.form-check-input {
    width: 1.25rem;
    height: 1.25rem;
    margin-top: 0.15rem;
}

.accordion-button:not(.collapsed) {
    background-color: #e7f3ff;
}
</style>

<?= $this->endSection() ?>
