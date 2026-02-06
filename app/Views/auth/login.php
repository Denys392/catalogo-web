<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Novias con Amor</title>
    
    <!-- CSS Base -->
    <link rel="stylesheet" href="<?= base_url('css/base.css') ?>">
    
    <!-- CSS Específicos -->
    <link rel="stylesheet" href="<?= base_url('css/layout.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/auth.css') ?>">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('img/favicon.png') ?>">
</head>
<body>

<div class="login-container">
    <div class="login-card">
        
        <!-- Header del login -->
        <div class="login-header">
            <img src="<?= base_url('img/logo.png') ?>" alt="Novias con Amor">
            <h1>Bienvenido</h1>
            <p>Inicia sesión en tu cuenta</p>
        </div>

        <!-- Mensajes -->
        <?php if (session('error')): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
                <?= session('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session('errors')): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle" style="margin-right: 8px;"></i>
                <strong>Por favor corrige los siguientes errores:</strong>
                <ul>
                    <?php foreach (session('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (session('message')): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
                <?= session('message') ?>
            </div>
        <?php endif; ?>

            <!-- Formulario -->
            <form action="<?= url_to('login') ?>" method="post" class="login-form">
                <?= csrf_field() ?>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope" style="margin-right: 6px; color: var(--color-primary);"></i>
                        Correo electrónico
                    </label>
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
                    <label for="password">
                        <i class="fas fa-lock" style="margin-right: 6px; color: var(--color-primary);"></i>
                        Contraseña
                    </label>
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
                    <label for="remember">Recordarme en este dispositivo</label>
                </div>

                <!-- Botón -->
                <button type="submit" class="btn-login" id="btn-login" data-lock-time="<?= isset($lockTime) ? (int)$lockTime : 0 ?>">
                    <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>
                    <span id="btn-text">Iniciar Sesión</span>
                </button>
                
                <!-- Mensaje de bloqueo con contador -->
                <div id="lockout-message" style="display: none; margin-top: 15px; padding: 12px; background-color: #fee; border: 1px solid #fcc; border-radius: 8px; text-align: center; color: #c33;">
                    <i class="fas fa-lock" style="margin-right: 8px;"></i>
                    Bloqueado. Espera <strong id="countdown">0</strong> segundos
                </div>
            </form>

            <!-- Link volver al sitio -->
            <div class="login-footer">
                <a href="<?= base_url('/') ?>">
                    <i class="fas fa-arrow-left"></i>
                    Volver al sitio web
                </a>
            </div>
        </div>
    </div>

<!-- JavaScript de throttling -->
<script src="<?= base_url('js/login-throttle.js') ?>"></script>

</body>
</html>