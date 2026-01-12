<?= view('layout/header') ?>

<!-- Cabecera de categoría -->
<section class="page-header padded">
    <div class="container">
        <h1 class="tile-2"><?= esc($categoria['nombre']) ?></h1>
        <p class="subtitle">Descubre nuestra colección exclusiva</p>
    </div>
</section>

<!-- Grid de vestidos -->
<section class="catalogo-grid padded bg-light">
    <div class="container">
        <?php if (empty($vestidos)): ?>
            <div class="empty-state">
                <p>No hay vestidos disponibles en esta categoría.</p>
                <a href="<?= base_url('catalogo') ?>" class="btn-primary">Ver todas las categorías</a>
            </div>
        <?php else: ?>
            <div class="grid-3">
                <?php foreach ($vestidos as $vestido): ?>
                    <div class="card-vestido">
                        <div class="card-img">
                            <?php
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
                                 alt="<?= esc($vestido['nombre']) ?>">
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
            </div>
        <?php endif; ?>
    </div>
</section>

<?= view('layout/footer') ?>