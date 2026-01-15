<?= view('layout/header') ?>

<div class="login-container">
        <div class="login-card">

            <!-- Mensajes -->
            <?php if (session('error')): ?>
                <div class="alert alert-error">
                    <?= session('error') ?>
                </div>
            <?php endif; ?>

            <?php if (session('errors')): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach (session('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Formulario -->
            <form action="<?= url_to('login') ?>" method="post" class="login-form">
                <?= csrf_field() ?>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?= old('email') ?>"
                        placeholder="tu@email.com"
                        required
                        autofocus>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="••••••••"
                        required>
                </div>

                <!-- Recordar sesión -->
                <div class="form-check">
                    <input 
                        type="checkbox" 
                        id="remember" 
                        name="remember" 
                        value="1">
                    <label for="remember">Recordarme</label>
                </div>

                <!-- Botón -->
                <button type="submit" class="btn-login">
                    Iniciar Sesión
                </button>
            </form>

            <!-- Link volver al sitio -->
            <div class="login-footer">
                <a href="<?= base_url('/') ?>">← Volver al sitio web</a>
            </div>
        </div>
    </div>

<?= view('layout/footer') ?>