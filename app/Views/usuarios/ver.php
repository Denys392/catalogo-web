<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('user/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('user/usuarios') ?>">Usuarios</a></li>
            <li class="breadcrumb-item active">Ver Usuario</li>
        </ol>
    </nav>

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Detalles del Usuario</h1>
            <p class="text-muted mb-0">Información completa del usuario</p>
        </div>
        <a href="<?= base_url('user/usuarios') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>

    <div class="row">
        <!-- Columna izquierda: Info del usuario -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <div class="avatar-circle bg-primary text-white mx-auto mb-3" style="width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user fa-3x"></i>
                    </div>
                    <h4 class="mb-1"><?= esc($usuarioVer->username) ?></h4>
                    <p class="text-muted mb-3">
                        <i class="fas fa-envelope me-2"></i><?= esc($usuarioVer->email) ?>
                    </p>
                    
                    <hr>
                    
                    <!-- Estado -->
                    <div class="mb-3">
                        <small class="text-muted d-block mb-2">Estado de la Cuenta</small>
                        <?php if ($usuarioVer->active == 1): ?>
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
                    <div class="text-muted small mb-3">
                        <i class="fas fa-calendar-alt me-2"></i>
                        Registrado: 
                        <?php if ($usuarioVer->created_at): ?>
                            <?= $usuarioVer->created_at->format('d/m/Y') ?>
                        <?php else: ?>
                            No disponible
                        <?php endif; ?>
                    </div>

                    <!-- Último acceso -->
                    <?php if ($usuarioVer->last_active): ?>
                    <div class="text-muted small">
                        <i class="fas fa-clock me-2"></i>
                        Último acceso: <?= $usuarioVer->last_active->format('d/m/Y H:i') ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Roles asignados -->
            <div class="card shadow-sm">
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
                    <p class="text-muted mb-0">No tiene roles asignados</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Columna derecha: Permisos -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0">
                        <i class="fas fa-key me-2"></i>Permisos del Usuario
                        <span class="badge bg-primary ms-2"><?= count($permisos) ?></span>
                    </h6>
                </div>
                <div class="card-body">
                    <?php if (!empty($permisosAgrupados)): ?>
                    <div class="row">
                        <?php foreach ($permisosAgrupados as $categoria => $grupo): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card border">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-folder me-2"></i><?= esc($grupo['nombre']) ?>
                                        <span class="badge bg-secondary"><?= count($grupo['permisos']) ?></span>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled mb-0">
                                        <?php foreach ($grupo['permisos'] as $permiso): ?>
                                        <li class="mb-2">
                                            <i class="fas fa-check text-success me-2"></i>
                                            <small><?= esc($permiso['descripcion']) ?></small>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-key fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Este usuario no tiene permisos asignados</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Acciones rápidas -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-cog me-2"></i>Acciones</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <?php if (tiene_permiso('usuario.asignar_rol')): ?>
                        <a href="<?= base_url('user/usuarios/roles/' . $usuarioVer->id) ?>" class="btn btn-primary">
                            <i class="fas fa-user-tag me-2"></i>Gestionar Roles
                        </a>
                        <?php endif; ?>
                        
                        <?php if (tiene_permiso('usuario.cambiar_estado')): ?>
                        <?php if ($usuarioVer->active == 1): ?>
                        <form action="<?= base_url('user/usuarios/cambiar-estado/' . $usuarioVer->id) ?>" method="POST" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-warning" onclick="return confirm('¿Desactivar este usuario?')">
                                <i class="fas fa-ban me-2"></i>Desactivar Usuario
                            </button>
                        </form>
                        <?php else: ?>
                        <form action="<?= base_url('user/usuarios/cambiar-estado/' . $usuarioVer->id) ?>" method="POST" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-success" onclick="return confirm('¿Activar este usuario?')">
                                <i class="fas fa-check me-2"></i>Activar Usuario
                            </button>
                        </form>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    box-shadow: 0 0 20px rgba(13, 110, 253, 0.3);
}
</style>

<?= $this->endSection() ?>
