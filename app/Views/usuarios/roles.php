<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('user/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('user/usuarios') ?>">Usuarios</a></li>
            <li class="breadcrumb-item active">Gestionar Roles</li>
        </ol>
    </nav>

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Gestionar Roles</h1>
            <p class="text-muted mb-0">Asigna o retira roles al usuario: <strong><?= esc($usuarioEditar['username']) ?></strong></p>
        </div>
        <a href="<?= base_url('user/usuarios') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-tag me-2"></i>Roles de <?= esc($usuarioEditar['username']) ?>
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('user/usuarios/actualizar-roles/' . $usuarioEditar['id']) ?>" method="POST">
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

                        <!-- Rol del usuario (selección única) -->
                        <h6 class="mb-3">Selecciona el rol para este usuario:</h6>
                        
                        <?php if (!empty($rolesDisponibles)): ?>
                        <?php 
                        // Obtener el ID del rol asignado actual
                        $rolAsignadoId = !empty($rolesAsignados) ? $rolesAsignados[0]['id'] : null;
                        ?>
                        
                        <?php foreach ($rolesDisponibles as $rol): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="radio" 
                                           name="rol" 
                                           value="<?= $rol['id'] ?>" 
                                           id="rol<?= $rol['id'] ?>"
                                           <?= $rolAsignadoId == $rol['id'] ? 'checked' : '' ?>
                                           required>
                                    <label class="form-check-label" for="rol<?= $rol['id'] ?>">
                                        <div class="d-flex align-items-start">
                                            <div>
                                                <h6 class="mb-1">
                                                    <i class="fas fa-shield-alt text-primary me-2"></i>
                                                    <?= esc($rol['nombre']) ?>
                                                </h6>
                                                <?php if (!empty($rol['descripcion'])): ?>
                                                <p class="text-muted mb-0"><?= esc($rol['descripcion']) ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            No hay roles disponibles en el sistema.
                        </div>
                        <?php endif; ?>
                        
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
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="<?= base_url('user/usuarios') ?>" class="btn btn-secondary">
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
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Información sobre Roles</h6>
                </div>
                <div class="card-body">
                    <p><strong>Los roles determinan los permisos del usuario:</strong></p>
                    <ul>
                        <li>Un usuario solo puede tener <strong>un rol</strong> asignado</li>
                        <li>Los permisos del usuario provienen de su rol</li>
                        <li>Puedes desactivar permisos específicos desde "Gestionar Permisos"</li>
                        <li>Si no asignas ningún rol, el usuario no tendrá permisos</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.form-check-input {
    width: 1.5rem;
    height: 1.5rem;
    margin-top: 0.15rem;
}

.form-check-label {
    cursor: pointer;
    width: 100%;
}

.card:hover {
    box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.15);
}

.accordion-button:not(.collapsed) {
    background-color: #e7f3ff;
}
</style>

<script>
// Cargar permisos según rol seleccionado
function cargarPermisos() {
    const rolChecked = document.querySelector('input[name="rol"]:checked');
    const rolesIds = rolChecked ? [rolChecked.value] : [];
    
    const seccionPermisos = document.getElementById('seccionPermisos');
    const loadingPermisos = document.getElementById('loadingPermisos');
    const permisosContainer = document.getElementById('permisosContainer');
    
    console.log('Rol seleccionado:', rolesIds);
    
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
    formData.append('user_id', '<?= $usuarioEditar["id"] ?>');
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    
    console.log('Enviando petición a:', '<?= base_url('user/usuarios/obtener-permisos-usuario') ?>');
    
    // Petición AJAX
    fetch('<?= base_url('user/usuarios/obtener-permisos-usuario') ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => {
        console.log('Respuesta recibida:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Datos recibidos:', data);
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
                                       ${permiso.permitido == 1 ? 'checked' : ''}>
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
            permisosContainer.innerHTML = '<p class="text-muted">No hay permisos disponibles para el rol seleccionado.</p>';
        }
    })
    .catch(error => {
        console.error('Error al cargar permisos:', error);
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

// Añadir event listener a los radio buttons
document.addEventListener('DOMContentLoaded', function() {
    const radioButtons = document.querySelectorAll('input[name="rol"]');
    radioButtons.forEach(radio => {
        radio.addEventListener('change', cargarPermisos);
    });
    
    // Cargar permisos si hay un rol pre-seleccionado
    const rolChecked = document.querySelector('input[name="rol"]:checked');
    if (rolChecked) {
        cargarPermisos();
    }
});
</script>

<?= $this->endSection() ?>
