<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Gestión de Usuarios</h1>
            <p class="text-muted mb-0">Administra los usuarios del sistema</p>
        </div>
        <?php if (tiene_permiso('usuario.crear')): ?>
        <a href="<?= base_url('user/usuarios/crear') ?>" class="btn btn-primary">
            <i class="fas fa-user-plus me-2"></i>Nuevo Usuario
        </a>
        <?php endif; ?>
    </div>

    <!-- Mensajes -->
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

    <!-- Tabla de usuarios -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-users me-2"></i>Usuarios Registrados
                <span class="badge bg-primary ms-2"><?= count($usuarios) ?></span>
            </h6>
        </div>
        <div class="card-body">
            <?php if (empty($usuarios)): ?>
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <p class="text-muted">No hay usuarios registrados</p>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="8%">ID</th>
                            <th width="20%">Usuario</th>
                            <th width="25%">Email</th>
                            <th width="17%">Roles</th>
                            <th width="10%" class="text-center">Estado</th>
                            <th width="20%" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td class="fw-bold">#<?= $usuario->id ?></td>
                            <td>
                                <i class="fas fa-user-circle text-primary me-2"></i>
                                <?= esc($usuario->username) ?>
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="fas fa-envelope me-1"></i><?= esc($usuario->email ?? 'No disponible') ?>
                                </small>
                            </td>
                            <td>
                                <?php if (!empty($usuario->roles)): ?>
                                    <?php foreach ($usuario->roles as $rol): ?>
                                    <span class="badge bg-info text-dark me-1">
                                        <?= esc($rol['nombre']) ?>
                                    </span>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="text-muted">Sin roles</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($usuario->active == 1): ?>
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle me-1"></i>Activo
                                </span>
                                <?php else: ?>
                                <span class="badge bg-danger">
                                    <i class="fas fa-times-circle me-1"></i>Inactivo
                                </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="<?= base_url('user/usuarios/ver/' . $usuario->id) ?>" 
                                       class="btn btn-sm btn-outline-info" 
                                       title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <?php if (tiene_permiso('usuario.asignar_rol')): ?>
                                    <a href="<?= base_url('user/usuarios/roles/' . $usuario->id) ?>" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Gestionar roles">
                                        <i class="fas fa-user-tag"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if (tiene_permiso('usuario.asignar_permiso')): ?>
                                    <a href="<?= base_url('user/usuarios/permisos/' . $usuario->id) ?>" 
                                       class="btn btn-sm btn-outline-warning" 
                                       title="Gestionar permisos">
                                        <i class="fas fa-key"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if (tiene_permiso('usuario.cambiar_estado')): ?>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-<?= $usuario->active == 1 ? 'warning' : 'success' ?>" 
                                            onclick="cambiarEstado(<?= $usuario->id ?>, '<?= esc($usuario->username) ?>', <?= $usuario->active ?>)"
                                            title="<?= $usuario->active == 1 ? 'Desactivar' : 'Activar' ?>">
                                        <i class="fas fa-<?= $usuario->active == 1 ? 'ban' : 'check' ?>"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal cambiar estado -->
<div class="modal fade" id="modalCambiarEstado" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Cambio de Estado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="mensajeEstado"></p>
                <p class="text-warning mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <span id="advertenciaEstado"></span>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-warning" id="btnConfirmarEstado">
                    Confirmar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Formulario oculto para cambiar estado -->
<form id="formCambiarEstado" method="POST" action="" style="display: none;">
    <?= csrf_field() ?>
</form>

<script>
let usuarioIdEstado = null;

function cambiarEstado(id, username, estadoActual) {
    usuarioIdEstado = id;
    const accion = estadoActual == 1 ? 'desactivar' : 'activar';
    const mensaje = estadoActual == 1 
        ? `¿Estás seguro de desactivar al usuario <strong>${username}</strong>?`
        : `¿Estás seguro de activar al usuario <strong>${username}</strong>?`;
    const advertencia = estadoActual == 1
        ? 'El usuario no podrá iniciar sesión.'
        : 'El usuario podrá iniciar sesión nuevamente.';
    
    document.getElementById('mensajeEstado').innerHTML = mensaje;
    document.getElementById('advertenciaEstado').textContent = advertencia;
    
    const modal = new bootstrap.Modal(document.getElementById('modalCambiarEstado'));
    modal.show();
}

document.getElementById('btnConfirmarEstado')?.addEventListener('click', function() {
    if (usuarioIdEstado) {
        const form = document.getElementById('formCambiarEstado');
        form.action = '<?= base_url('user/usuarios/cambiar-estado/') ?>' + usuarioIdEstado;
        form.submit();
    }
});
</script>

<style>
.btn-group .btn {
    padding: 0.25rem 0.5rem;
}
</style>

<?= $this->endSection() ?>
