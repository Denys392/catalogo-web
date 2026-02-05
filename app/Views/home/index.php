<?= view('layout/header') ?>

<!-- Banner Principal -->
<section class="hero-banner">
    <div class="hero-content">
        <h1>Novias con Amor</h1>
        <p>Los vestidos perfectos para tu día especial</p>
        <a href="<?= base_url('catalogo') ?>" class="btn-primary">Ver catálogo</a>
    </div>
</section>

<!-- Mensaje de Bienvenida -->
<section class="bienvenida padded">
    <div class="container">
        <h2>¡Bienvenida a <?= esc($whatsapp_nombre) ?>!</h2>
        <p>Aquí encontrarás los mejores vestidos y accesorios para ese día tan especial.  
            Nuestra tienda ofrece una colección de diseños, pensados para hacer de tu boda
            un momento inolvidable.  Además, contamos con asesores especializados que te
            ayudarán a elegir el vestido perfecto para ti.</p>
        <div class="btn-center">
            <a href="<?= base_url('nosotros') ?>" class="btn-secondary">Conoce más</a>
        </div>
    </div>
</section>

<!-- Categorías -->
<section class="categorias padded">
    <div class="container">
        <h2>Nuestras Categorías</h2>
        <p class="subtitle">¡Los mejores vestidos para <strong id="categoria-texto">todas</strong>!</p>

        <div class="grid-3">
            <?php if (!empty($categorias)): ?>
                <?php foreach ($categorias as $index => $categoria): ?>
                    <div class="card-categoria">
                        <a href="<?= base_url('catalogo/categoria/' . esc($categoria['slug'])) ?>">
                            <div class="card-img-wrapper">
                                <?php 
                                $imagenUrl = !empty($categoria['image_categoria']) 
                                    ? base_url('uploads/categorias/' . esc($categoria['image_categoria']))
                                    : base_url('img/categoria/' . esc($categoria['slug']) . '.png');
                                ?>
                                <img src="<?= $imagenUrl ?>" 
                                     alt="<?= esc($categoria['nombre']) ?>"
                                     onmouseover="cambiarTextoCategoria('<?= esc(strtolower($categoria['nombre']), 'js') ?>')"
                                     onmouseout="cambiarTextoCategoria('todas')">
                            </div>
                            <h3><?= esc($categoria['nombre']) ?></h3>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay categorías disponibles. </p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Vestidos Destacados -->
<section class="vestidos-destacados padded bg-light">
    <div class="container">
        <h2>Vestidos Destacados</h2>
        <div class="grid-3">
            <?php if (!empty($vestidosDestacados)): ?>
                <?php foreach ($vestidosDestacados as $vestido): ?>
                    <div class="card-vestido">
                        <div class="card-img">
                            <img src="<?= base_url('uploads/vestidos/' . esc($vestido['imagen'])) ?>" 
                                 alt="<?= esc($vestido['nombre']) ?>">
                            <span class="badge">✨ Destacado</span>
                        </div>
                        <div class="card-body">
                            <h3><?= esc($vestido['nombre']) ?></h3>
                            <p class="codigo">Código: #<?= str_pad($vestido['id'], 4, '0', STR_PAD_LEFT) ?></p>
                            <a href="<?= base_url('catalogo/vestido/' . $vestido['id']) ?>" class="btn-ver-mas">
                                Ver más
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay vestidos disponibles. </p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Galería de Fotos -->
<section class="galeria padded">
    <div class="container">
        <h2>Galería de Momentos Especiales</h2>
        
        <?php if (!empty($imagenesGaleria)): ?>
            <div class="grid-3">
                <?php foreach (array_slice($imagenesGaleria, 0, 6) as $imagen): ?>
                    <div class="galeria-item">
                        <img src="<?= base_url('uploads/vestidos/' . esc($imagen['ruta'])) ?>" 
                             alt="<?= esc($imagen['nombre']) ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="grid-3">
                <div class="galeria-item"><img src="<?= base_url('img/img1.jpg') ?>" alt="Galería 1"></div>
                <div class="galeria-item"><img src="<?= base_url('img/img2.jpg') ?>" alt="Galería 2"></div>
                <div class="galeria-item"><img src="<?= base_url('img/img3.jpg') ?>" alt="Galería 3"></div>
                <div class="galeria-item"><img src="<?= base_url('img/img4.png') ?>" alt="Galería 4"></div>
                <div class="galeria-item"><img src="<?= base_url('img/img5.jpg') ?>" alt="Galería 5"></div>
                <div class="galeria-item"><img src="<?= base_url('img/img6.jpg') ?>" alt="Galería 6"></div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Nueva Colección -->
<section class="nueva-coleccion padded bg-light">
    <div class="container">
        <h2>Nueva Colección 2026</h2>
        <div class="grid-3">
            <?php if (!empty($vestidosNuevos)): ?>
                <?php foreach ($vestidosNuevos as $vestido): ?>
                    <div class="card-vestido">
                        <div class="card-img">
                            <img src="<?= base_url('uploads/vestidos/' . esc($vestido['imagen'])) ?>" 
                                 alt="<?= esc($vestido['nombre']) ?>">
                            <span class="badge badge-new">Nuevo</span>
                        </div>
                        <div class="card-body">
                            <h3><?= esc($vestido['nombre']) ?></h3>
                            <p class="codigo">Código: #<?= str_pad($vestido['id'], 4, '0', STR_PAD_LEFT) ?></p>
                            <a href="<?= base_url('catalogo/vestido/' .  $vestido['id']) ?>" class="btn-ver-mas">
                                Ver más
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay vestidos nuevos disponibles.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Ubicación -->
<section class="ubicacion padded">
    <div class="container">
        <h2>Nuestra Ubicación</h2>
        <p>¡Estamos ubicados a solo una cuadra de la Plaza Mayor de Lima!</p>
        
        <div class="ubicacion-info">
            <p><strong>📍 Dirección:</strong></p>
            <p><?= esc($direccion) ?></p>
            <p><?= esc($referencia) ?></p>
            
            <div class="btn-center">
                <a href="<?= esc($link_maps) ?>" 
                   target="_blank" 
                   class="btn-primary">
                    Ver en Google Maps
                </a>
                <!-- <a href="https://waze.com/ul? ll=-12.046929,-77.029864&navigate=yes" 
                   target="_blank" 
                   class="btn-secondary">
                    Abrir en Waze
                </a> -->
            </div>
        </div>
    </div>
</section>

<!-- Horarios -->
<section class="horarios padded bg-light">
    <div class="container">
        <h2>Nuestros Horarios</h2>
        <div class="horarios-grid">
            <div class="horario-item">Lunes:  11:00 AM - 8:00 PM</div>
            <div class="horario-item">Martes: 11:00 AM - 8:00 PM</div>
            <div class="horario-item">Miércoles: 11:00 AM - 8:00 PM</div>
            <div class="horario-item">Jueves: 11:00 AM - 8:00 PM</div>
            <div class="horario-item">Viernes: 9:00 AM - 8:00 PM</div>
            <div class="horario-item">Sábado: 9:00 AM - 8:00 PM</div>
            <div class="horario-item cerrado">Domingo:  Cerrado</div>
            <div class="horario-item cerrado">Feriados: Cerrado</div>
        </div>
    </div>
</section>

<script>
    function cambiarTextoCategoria(categoria) {
        const elemento = document.getElementById('categoria-texto');
        if (elemento) {
            elemento.textContent = categoria;
        }
    }
</script>

<?= view('layout/footer') ?>