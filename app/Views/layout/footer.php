</main>

<footer class="footer">
    <div class="footer-container">
        <!-- Columna 1: Logo y descripción -->
        <div class="footer-col">
            <div class="footer-logo">
                <img src="<?= base_url('img/logo.png') ?>" alt="Novias con Amor">
            </div>
            <p class="footer-desc">
                Vestidos elegantes para tu día especial. <br>
                Atención personalizada desde 2015.
            </p>
        </div>

        <!-- Columna 2: Enlaces rápidos -->
        <div class="footer-col">
            <h4>Navegación</h4>
            <ul class="footer-links">
                <li><a href="<?= base_url('/') ?>">Inicio</a></li>
                <li><a href="<?= base_url('catalogo') ?>">Catálogo</a></li>
                <li><a href="<?= base_url('nosotros') ?>">Nosotros</a></li>
                <li><a href="<?= base_url('contacto') ?>">Contacto</a></li>
            </ul>
        </div>

        <!-- Columna 3: Categorías -->
        <div class="footer-col">
            <h4>Categorías</h4>
            <ul class="footer-links">
                <li><a href="<?= base_url('catalogo/categoria/novias') ?>">Novias</a></li>
                <li><a href="<?= base_url('catalogo/categoria/quinceaneras') ?>">Quinceañeras</a></li>
                <li><a href="<?= base_url('catalogo/categoria/protagonistas') ?>">Protagonistas</a></li>
            </ul>
        </div>

        <!-- Columna 4: Contacto -->
        <div class="footer-col">
            <h4>Contacto</h4>
            <?php $whatsappConfig = config('WhatsApp'); ?>
            <ul class="footer-contact">
                <li><?= esc($whatsappConfig->direccion) ?></li>
                <li><?= whatsapp_telefono_formateado() ?></li>
                <li><?= esc($whatsappConfig->correo) ?></li>
            </ul>
        </div>
    </div>

    <!-- Redes sociales -->
    <div class="footer-social">
        <a href="https://www.facebook.com/noviasconamor"><i class="fa-brands fa-facebook"></i></a>
        <a href="https://www.tiktok.com/@noviasconamor.oficial"><i class="fa-brands fa-tiktok"></i></a>
        <a href="<?= whatsapp_url(null,'¡Hola! Quiero más información.') ?>"><i class="fa-brands fa-whatsapp"></i></a>

    </div>

    <!-- Copyright -->
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Novias con Amor. Todos los derechos reservados.</p>
        <p>Desarrollado por <strong>Egresados Code</strong></p>
    </div>
</footer>

<!-- JavaScript -->
<script src="<?= base_url('js/layout.js') ?>"></script>

</body>
</html>