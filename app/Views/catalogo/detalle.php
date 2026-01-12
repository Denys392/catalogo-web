<?= view('layout/header') ?>
<link rel="stylesheet" href="<?= base_url('css/producto.css') ?>">

<div class="producto-container">
    <table class="tbl-producto">
        <tr>
            <td class="foto-producto">
                <div class="imagen-principal-container">
                    <img id="imagen-principal" 
                         src="<?= base_url('uploads/vestidos/' . (! empty($coloresConImagenes[0]['imagenes'][0]['ruta']) ? $coloresConImagenes[0]['imagenes'][0]['ruta'] : 'placeholder.jpg')) ?>" 
                         alt="<?= esc($vestido['nombre']) ?>">
                </div>
                
                <div class="miniaturas-container" id="miniaturas-container">
                    <?php if (!empty($coloresConImagenes[0]['imagenes'])): ?>
                        <?php foreach ($coloresConImagenes[0]['imagenes'] as $index => $img): ?>
                            <img class="miniatura <?= $index === 0 ? 'active' : '' ?>" 
                                 src="<?= base_url('uploads/vestidos/' . $img['ruta']) ?>" 
                                 alt="Vista <?= $index + 1 ?>"
                                 onclick="cambiarImagenPrincipal('<?= base_url('uploads/vestidos/' . $img['ruta']) ?>')">
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </td>

            <td class="info-producto">
                <p class="regresar">
                    <a href="<?= base_url('catalogo') ?>">
                        ← Ver más vestidos
                    </a>
                </p>

                <p class="cat-producto">
                    Categoría: 
                    <a href="<?= base_url('catalogo/categoria/' . $categoria['slug']) ?>">
                        <?= esc($categoria['nombre']) ?>
                    </a>
                </p>
                
                <h1 class="titulo-producto"><?= esc($vestido['nombre']) ?></h1>
                <p class="cod-producto">Código de producto: #<?= str_pad($vestido['id'], 4, '0', STR_PAD_LEFT) ?></p>

                <hr>

                <?php if (!empty($vestido['descripcion'])): ?>
                    <p class="descripcion-producto"><?= esc($vestido['descripcion']) ?></p>
                <?php endif; ?>

                <?php if (!empty($coloresConImagenes)): ?>
                <div class="colores-container">
                    <p class="label-colores"><strong>Colores disponibles:</strong></p>
                    <div class="colores-lista">
                        <?php foreach ($coloresConImagenes as $index => $c): ?>
                            <label class="color-option">
                                <input type="radio" 
                                       name="color" 
                                       value="<?= $index ?>" 
                                       data-index="<?= $index ?>"
                                       data-imagenes='<?= json_encode($c['imagenes']) ?>'
                                       <?= $index === 0 ? 'checked' : '' ?>
                                       onchange="cambiarColor(this)">
                                <span class="color-muestra" style="background-color:  <?= esc($c['hex']) ?>;"></span>
                                <span class="color-nombre"><?= esc($c['color']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (! empty($tallas)): ?>
                <div class="tallas-container">
                    <p class="label-tallas"><strong>Tallas disponibles:</strong></p>
                    <div class="tallas-lista">
                        <?php foreach ($tallas as $talla): ?>
                            <span class="talla-badge"><?= esc($talla['nombre']) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="acciones-producto">
                    <button class="btn-agregar" onclick="solicitarInformacion()">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="btn-icon">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                        </svg>
                        Solicitar más información
                    </button>
                    <a href="<?= base_url('catalogo/categoria/' . $categoria['slug']) ?>" class="btn-secundario" style="display: inline-block; text-align: center; text-decoration: none; line-height: 1.5;">
                        Ver más de <?= esc($categoria['nombre']) ?>
                    </a>
                </div>

                <p class="nota-info">Consulta nuestra <a href="<?= base_url('tallas') ?>">guía de tallas</a></p>

            </td>
        </tr>
    </table>
</div>

<?= view('layout/footer') ?>

<script>
    const coloresData = <?= json_encode($coloresConImagenes) ?>;
    const baseUrl = '<?= base_url('uploads/vestidos/') ?>';
    
    function cambiarColor(radioButton) {
        const index = radioButton.dataset.index;
        const imagenes = JSON.parse(radioButton.dataset.imagenes);
        
        if (imagenes.length > 0) {
            const imagenPrincipal = document.getElementById('imagen-principal');
            imagenPrincipal.src = baseUrl + imagenes[0].ruta;
            
            actualizarMiniaturas(imagenes);
        }
    }
    
    function actualizarMiniaturas(imagenes) {
        const container = document.getElementById('miniaturas-container');
        container.innerHTML = '';
        
        imagenes.forEach((img, index) => {
            const miniatura = document.createElement('img');
            miniatura.src = baseUrl + img.ruta;
            miniatura.className = 'miniatura' + (index === 0 ? ' active' : '');
            miniatura.alt = 'Vista ' + (index + 1);
            miniatura.onclick = function() {
                cambiarImagenPrincipal(this.src);
            };
            container.appendChild(miniatura);
        });
    }
    
    function cambiarImagenPrincipal(src) {
        const imagenPrincipal = document.getElementById('imagen-principal');
        imagenPrincipal.src = src;
        
        document.querySelectorAll('.miniatura').forEach(mini => {
            mini.classList.remove('active');
            if (mini.src === src) {
                mini.classList.add('active');
            }
        });
    }
    
    function solicitarInformacion() {
        const colorSeleccionado = document.querySelector('input[name="color"]:checked');

        if (!colorSeleccionado) {
            alert('Selecciona un color primero');
            return;
        }

        const colorIndex = colorSeleccionado.dataset.index;
        const colorNombre = coloresData[colorIndex].color;

        const vestidoId = '<?= $vestido['id'] ?>';

        const url =
            '<?= base_url('contacto/whatsapp/vestido/') ?>' +
            vestidoId +
            '?color=' + encodeURIComponent(colorNombre);

        window.location.href = url;
    }
</script>