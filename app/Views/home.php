<?php

declare(strict_types=1);

// Centraliza el escape de valores que llegan a atributos y texto HTML.
$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Encuentra y publica anuncios de productos y servicios en AvisoWeb, el mercado local de Bolivia.">
    <title>AvisoWeb — encuentra lo que buscas</title>
    <script>
        (() => {
            let savedTheme = null;
            try {
                savedTheme = localStorage.getItem('avisoweb-theme');
            } catch (error) {
                // La página conserva el tema oscuro cuando el navegador bloquea el almacenamiento local.
            }
            const theme = savedTheme === 'light' || savedTheme === 'dark' ? savedTheme : 'dark';
            document.documentElement.dataset.bsTheme = theme;
            document.documentElement.dataset.theme = theme;
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/main.css" rel="stylesheet">
    <script src="/assets/js/theme.js" defer></script>
</head>
<body>
<header class="site-header">
    <nav class="navbar navbar-expand-lg container py-3" aria-label="Navegación principal">
        <a class="navbar-brand brand" href="/" aria-label="AvisoWeb, inicio"><span class="brand-mark"><i class="bi bi-megaphone-fill"></i></span>Aviso<span>Web</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Abrir menú"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNavigation">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item"><a class="nav-link active" href="#anuncios">Explorar anuncios</a></li>
                <li class="nav-item"><a class="nav-link" href="#categorias">Categorías</a></li>
                <li class="nav-item"><a class="nav-link" href="#footer">Sobre AvisoWeb</a></li>
            </ul>
            <div class="nav-actions d-flex align-items-center gap-3">
                <button class="theme-toggle" type="button" data-theme-toggle aria-label="Cambiar a tema claro"><i class="bi bi-sun-fill" aria-hidden="true"></i></button>
                <a class="btn btn-primary publish-button" href="#publicar"><i class="bi bi-plus-lg me-1"></i> Publicar anuncio</a>
            </div>
        </div>
    </nav>
</header>

<main>
    <section class="hero-section" aria-labelledby="hero-heading">
        <div class="hero-orbit hero-orbit-one" aria-hidden="true"></div>
        <div class="hero-orbit hero-orbit-two" aria-hidden="true"></div>
        <div class="container hero-layout">
            <div class="hero-copy-column">
                <p class="eyebrow"><span></span> EL MERCADO LOCAL, MÁS CERCA</p>
                <h1 id="hero-heading">Lo que buscas.<br><span>Está más cerca.</span></h1>
                <p class="hero-copy">Encuentra productos, servicios y nuevas oportunidades de personas cerca de ti.</p>
                <form class="search-panel" role="search" action="#anuncios" method="get">
                    <label class="search-input"><i class="bi bi-search" aria-hidden="true"></i><span class="visually-hidden">Buscar anuncios</span><input type="search" name="q" placeholder="¿Qué estás buscando?" autocomplete="off"></label>
                    <span class="search-divider" aria-hidden="true"></span>
                    <label class="location-input"><i class="bi bi-geo-alt" aria-hidden="true"></i><span class="visually-hidden">Ubicación</span><input type="text" name="ubicacion" placeholder="Toda Bolivia"></label>
                    <button type="submit" class="btn btn-primary search-button" aria-label="Buscar anuncios"><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                </form>
                <p class="popular-searches"><span>Popular:</span><a href="#anuncios">departamentos</a><a href="#anuncios">celulares</a><a href="#anuncios">autos usados</a></p>
            </div>
            <div class="hero-gallery" aria-label="Selección de anuncios destacados">
                <figure class="hero-photo hero-photo-main"><img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Computadora portátil MacBook Air en un escritorio" fetchpriority="high"><figcaption><span class="hero-photo-category"><i class="bi bi-laptop" aria-hidden="true"></i> Tecnología</span><span class="hero-photo-title">MacBook Air M2</span></figcaption></figure>
                <figure class="hero-photo hero-photo-small"><img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&amp;fit=crop&amp;w=520&amp;q=82" alt="Cámara fotográfica Sony Alpha" loading="eager"><figcaption><i class="bi bi-camera" aria-hidden="true"></i> Cámara Sony Alpha</figcaption></figure>
                <div class="hero-note"><span class="hero-note-icon"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i></span><span><strong>Oportunidades locales</strong><small>Encuentra algo cerca de ti</small></span></div>
                <span class="hero-gallery-index" aria-hidden="true">01 <i></i> 06</span>
            </div>
        </div>
    </section>

    <section class="category-section container" id="categorias" aria-labelledby="category-heading">
        <div class="section-heading compact-heading"><div><p class="eyebrow">EXPLORA POR INTERÉS</p><h2 id="category-heading">¿Qué estás buscando?</h2></div><a class="text-link" href="#anuncios">Ver todas <i class="bi bi-arrow-up-right"></i></a></div>
        <div class="category-grid">
            <?php foreach ($categories as $category): ?>
                <a class="category-card" href="#anuncios" aria-label="Anuncios de <?= $escape($category['name']) ?>">
                    <img src="https://images.unsplash.com/<?= $escape($category['image']) ?>?auto=format&amp;fit=crop&amp;w=520&amp;q=78" alt="" loading="lazy">
                    <span class="category-shade" aria-hidden="true"></span>
                    <span class="category-content"><span class="category-icon"><i class="bi <?= $escape($category['icon']) ?>" aria-hidden="true"></i></span><span><?= $escape($category['name']) ?></span></span>
                    <i class="bi bi-arrow-up-right category-arrow" aria-hidden="true"></i>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="listings-section container" id="anuncios" aria-labelledby="listings-heading">
        <div class="section-heading"><div><p class="eyebrow">LO NUEVO EN AVISOWEB</p><h2 id="listings-heading">Anuncios recientes</h2><p class="section-subtitle">Descubre oportunidades cerca de ti.</p></div><a class="outline-link" href="#anuncios">Explorar anuncios <i class="bi bi-arrow-right ms-1"></i></a></div>
        <div class="row g-4">
            <?php foreach ($listings as $listing): ?>
                <div class="col-sm-6 col-lg-4">
                    <article class="listing-card">
                        <div class="listing-image-wrap">
                            <img class="listing-image" src="https://images.unsplash.com/<?= $escape($listing['image']) ?>?auto=format&amp;fit=crop&amp;w=720&amp;q=80" alt="<?= $escape($listing['title']) ?>" loading="lazy">
                            <?php if ($listing['featured']): ?><span class="featured-badge"><i class="bi bi-stars" aria-hidden="true"></i> Destacado</span><?php endif; ?>
                            <button class="favorite-button" type="button" aria-label="Guardar <?= $escape($listing['title']) ?>"><i class="bi bi-heart" aria-hidden="true"></i></button>
                        </div>
                        <div class="listing-body">
                            <div class="listing-meta"><span><i class="bi <?= $escape($listing['icon']) ?>" aria-hidden="true"></i> <?= $escape($listing['category']) ?></span><span><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= $escape($listing['location']) ?></span></div>
                            <h3><?= $escape($listing['title']) ?></h3>
                            <p class="listing-price"><?= $escape($listing['price']) ?></p>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="publish-banner container" id="publicar"><div class="publish-banner-icon"><i class="bi bi-megaphone" aria-hidden="true"></i></div><div><p class="eyebrow">TU PRÓXIMA OPORTUNIDAD EMPIEZA AQUÍ</p><h2>¿Tienes algo para ofrecer?</h2><p>Conecta con personas que buscan exactamente lo que tienes.</p></div><a class="btn btn-primary" href="#publicar">Publicar anuncio <i class="bi bi-arrow-right ms-2"></i></a></section>
</main>

<footer class="site-footer" id="footer"><div class="container footer-content"><a class="navbar-brand brand" href="/" aria-label="AvisoWeb, inicio"><span class="brand-mark"><i class="bi bi-megaphone-fill"></i></span>Aviso<span>Web</span></a><p>El lugar donde las buenas oportunidades se encuentran.</p><small>© <?= date('Y') ?> AvisoWeb. Una iniciativa local.</small></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
