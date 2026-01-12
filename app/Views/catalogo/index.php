<?= view('layout/header') ?>

<!-- Cabecera del catálogo -->
<section class="page-header padded">
    <div class="container">
        <h1>Nuestro catálogo Completo</h1>
        <p class="subtitle">Explora toda nuestra colección de vestidos elegantes</p>
    </div>
</section>

<!-- Grid de vestidos -->
<section class="catalogo-grid padded bg-light">
    <div class="container">
        <?php if (empty($vestidos)): ?>
            <!-- Estado vacío -->
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1. 5" style="color: #C7A17A; margin: 0 auto 20px;">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                    <polyline points="21 15 16 10 5 21"></polyline>
                </svg>
                <h2>No hay vestidos disponibles</h2>
                <p>Estamos trabajando en traer nuevos diseños increíbles. </p>
                <div class="btn-center">
                    <a href="<?= base_url('/') ?>" class="btn-primary">Volver al inicio</a>
                </div>
            </div>
        <?php else:  ?>
            <!-- Grid de vestidos -->
            <div class="grid-3">
                <?php foreach ($vestidos as $vestido): ?>
                    <div class="card-vestido">
                        <a href="<?= base_url('catalogo/vestido/' . $vestido['id']) ?>">
                            <div class="card-img">
                                <?php
                                // Obtener primera imagen del vestido
                                $vestidoColorModel = new \App\Models\VestidoColorModel();
                                $imagenModel = new \App\Models\ImagenModel();
                                
                                $vestidoColor = $vestidoColorModel->where('vestido_id', $vestido['id'])->first();
                                $imagen = null;
                                
                                if ($vestidoColor) {
                                    $imagen = $imagenModel
                                        ->where('vestido_color_id', $vestidoColor['id'])
                                        ->orderBy('orden', 'ASC')
                                        ->first();
                                }
                                
                                $imagenRuta = $imagen ? $imagen['ruta'] : 'placeholder.jpg';
                                ?>
                                <img src="<?= base_url('uploads/vestidos/' . esc($imagenRuta)) ?>" 
                                     alt="<?= esc($vestido['nombre']) ?>"
                                     loading="lazy">
                                
                                <?php if (! empty($vestido['descripcion'])): ?>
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

            <!-- Información adicional -->
            <div class="catalogo-footer">
                <p>Mostrando <?= count($vestidos) ?> vestido<?= count($vestidos) != 1 ? 's' :  '' ?></p>
            </div>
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