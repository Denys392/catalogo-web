<?= $this->extend('layout/admin_layout') ?>

<?= $this->section('content') ?>

<!-- Título de la página -->
<div class="page-header">
    <h1>¡Bienvenido, <?= esc($user['username']) ?>!</h1>
    <p class="subtitle">Rol: <span class="badge badge-primary"><?= ucfirst($rol) ?></span></p>
</div>

<!-- Tarjetas de Estadísticas -->
<?php if (! empty($stats)): ?>
<div class="stats-grid">
    
    <?php if (isset($stats['vestidos'])): ?>
    <div class="stat-card">
        <div class="stat-icon pink">
            <i class="fas fa-tshirt"></i>
        </div>
        <div class="stat-info">
            <h3><?= $stats['vestidos'] ?></h3>
            <p>Vestidos Activos</p>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (isset($stats['categorias'])): ?>
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-folder"></i>
        </div>
        <div class="stat-info">
            <h3><?= $stats['categorias'] ?></h3>
            <p>Categorías</p>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (isset($stats['usuarios'])): ?>
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3><?= $stats['usuarios'] ?></h3>
            <p>Usuarios Activos</p>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (isset($stats['colores'])): ?>
    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-palette"></i>
        </div>
        <div class="stat-info">
            <h3><?= $stats['colores'] ?></h3>
            <p>Colores</p>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (isset($stats['tallas'])): ?>
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-ruler"></i>
        </div>
        <div class="stat-info">
            <h3><?= $stats['tallas'] ?></h3>
            <p>Tallas</p>
        </div>
    </div>
    <?php endif; ?>
    
</div>
<?php endif; ?>

<!-- Accesos Rápidos -->
<div class="section">
    <h2 class="section-title">Accesos Rápidos</h2>
    
    <div class="quick-actions-grid">
        <?php foreach ($accesos as $acceso): ?>
        <a href="<?= $acceso['url'] ?>" class="action-card <?= $acceso['color'] ?>">
            <div class="action-icon"><?= $acceso['icono'] ?></div>
            <h3><?= $acceso['titulo'] ?></h3>
            <p><?= $acceso['descripcion'] ?></p>
            <span class="action-arrow">→</span>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<!-- Actividad Reciente (opcional) -->
<div class="section">
    <h2 class="section-title">Actividad Reciente</h2>
    <div class="card">
        <p class="text-muted">No hay actividad reciente para mostrar.</p>
    </div>
</div>

<?= $this->endSection() ?>