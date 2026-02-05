<?= view('layout/header') ?>

<!-- Cabecera del catálogo -->
<section class="page-header padded">
    <div class="container">
        <h1>Nuestro catálogo Completo</h1>
        <p class="subtitle">Explora toda nuestra colección de vestidos elegantes</p>
    </div>
</section>

<!-- Grid de vestidos por categoría -->
<section class="catalogo-grid padded bg-light">
    <div class="container">
        <?php if (empty($vestidosPorCategoria)): ?>
            <!-- Estado vacío -->
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: #C7A17A; margin: 0 auto 20px;">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                    <polyline points="21 15 16 10 5 21"></polyline>
                </svg>
                <h2>No hay vestidos disponibles</h2>
                <p>Estamos trabajando en traer nuevos diseños increíbles.</p>
                <div class="btn-center">
                    <a href="<?= base_url('/') ?>" class="btn-primary">Volver al inicio</a>
                </div>
            </div>
        <?php else: ?>
            <!-- Vestidos agrupados por categoría -->
            <?php foreach ($vestidosPorCategoria as $grupo): ?>
                <div class="categoria-seccion">
                    <!-- Cabecera de categoría -->
                    <div class="categoria-header">
                        <h2><?= esc($grupo['categoria']['nombre']) ?></h2>
                        <a href="<?= base_url('catalogo/categoria/' . esc($grupo['categoria']['slug'])) ?>" class="btn-ver-mas-categoria">
                            Ver más vestidos →
                        </a>
                    </div>

                    <?php if (!empty($grupo['vestidos'])): ?>
                        <!-- Grid de vestidos (máximo 3) -->
                        <div class="grid-3">
                            <?php foreach ($grupo['vestidos'] as $vestido): ?>
                                <div class="card-vestido">
                                    <a href="<?= base_url('catalogo/vestido/' . $vestido['id']) ?>">
                                        <div class="card-img">
                                            <img src="<?= base_url('uploads/vestidos/' . esc($vestido['imagen'])) ?>" 
                                                 alt="<?= esc($vestido['nombre']) ?>"
                                                 loading="lazy">
                                            
                                            <?php if (!empty($vestido['descripcion'])): ?>
                                                <div class="card-overlay">
                                                    <p><?= esc(substr($vestido['descripcion'], 0, 80)) ?>...</p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </a>
                                    <div class="card-body">
                                        <h3>
                                            <a href="<?= base_url('catalogo/vestido/' . $vestido['id']) ?>">
                                                <?= esc($vestido['nombre']) ?>
                                            </a>
                                        </h3>
                                        <p class="codigo">Código: #<?= str_pad($vestido['id'], 4, '0', STR_PAD_LEFT) ?></p>
                                        <?php if (!empty($vestido['descripcion'])): ?>
                                            <p class="card-description"><?= esc(substr($vestido['descripcion'], 0, 60)) ?>...</p>
                                        <?php endif; ?>
                                        <a href="<?= base_url('catalogo/vestido/' . $vestido['id']) ?>" class="btn-ver-mas">
                                            Ver detalles
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <!-- Mensaje cuando no hay vestidos en esta categoría -->
                        <div class="categoria-vacia">
                            <p>Próximamente nuevos diseños en esta categoría.</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- CTA para contacto -->
<section class="cta-section padded">
    <div class="container">
        <div class="cta-content">
            <h2>¿No encuentras lo que buscas?</h2>
            <p>Contáctanos y te ayudaremos a encontrar el vestido perfecto para ti.</p>
            <div class="btn-center">
                <a href="<?= base_url('contacto') ?>" class="btn-primary">Contáctanos</a>
                <a href="<?= whatsapp_url(null, '¡Hola! Quiero información sobre los vestidos. ') ?>" 
                   target="_blank" 
                   class="btn-secondary">
                    WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<?= view('layout/footer') ?>