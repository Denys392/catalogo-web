<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Catálogo de Vestidos') ?></title>
    
    <!-- CSS Base -->
    <link rel="stylesheet" href="<?= base_url('css/base.css') ?>">
    
    <!-- CSS Específicos -->
    <link rel="stylesheet" href="<?= base_url('css/layout.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/home.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/producto.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/catalogo.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/contacto.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/nosotros.css') ?>">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('img/favicon.png') ?>">
</head>
<body>

<header class="header">
    <div class="header-container">
        <!-- Logo -->
        <div class="logo">
            <a href="<?= base_url('/') ?>">
                <img src="<?= base_url('img/logo.png') ?>" alt="Novias con Amor">
            </a>
        </div>

        <!-- Navegación Principal -->
        <nav class="nav-main" id="nav-main">
            <a href="<?= base_url('/') ?>" class="nav-link">Inicio</a>
            <a href="<?= base_url('catalogo') ?>" class="nav-link">Catálogo</a>
            <a href="<?= base_url('catalogo/categoria/novias') ?>" class="nav-link">Novias</a>
            <a href="<?= base_url('catalogo/categoria/quinceaneras') ?>" class="nav-link">Quinceañeras</a>
            <a href="<?= base_url('catalogo/categoria/protagonistas') ?>" class="nav-link">Protagonistas</a>
            <a href="<?= base_url('nosotros') ?>" class="nav-link">Nosotros</a>
            <a href="<?= base_url('contacto') ?>" class="nav-link">Contacto</a>
        </nav>

        <!-- Acciones del header -->
        <div class="header-actions">
            <!-- Búsqueda (opcional) -->
            <button class="btn-search" id="btn-search" aria-label="Buscar">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
            </button>

            <!-- Usuario -->
            <a href="<?= base_url('login') ?>" class="btn-user" aria-label="Usuario">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </a>

            <!-- Menú hamburguesa -->
            <button class="hamburger" id="hamburger" aria-label="Menú">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>

    <!-- Barra de búsqueda desplegable -->
    <div class="search-bar" id="search-bar">
        <div class="search-container">
            <input type="text" 
                   id="search-input" 
                   placeholder="Buscar vestidos..."
                   autocomplete="off">
            <button class="btn-close-search" id="btn-close-search">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <div class="search-results" id="search-results"></div>
    </div>

    <!-- Overlay para menú móvil -->
    <div class="menu-overlay" id="menu-overlay"></div>
</header>

<main class="main-content">