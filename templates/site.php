<?php

declare(strict_types=1);

$site = require __DIR__ . '/../content/site.php';

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function site_path(string $file = ''): string
{
    $directory = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'), '/\\');
    return $directory . '/' . ltrim($file, '/');
}

function home_link(string $anchor = ''): string
{
    $fragment = $anchor === '' ? '' : '#' . $anchor;
    return $fragment !== '' && basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php'
        ? $fragment
        : site_path() . $fragment;
}

function nav_url(string $id): string
{
    return $id === 'accueil' ? home_link('accueil') : site_path($id . '.php');
}

function project_url(string $slug): string
{
    return site_path('realisation.php') . '?projet=' . rawurlencode($slug);
}

function service_contact_url(string $serviceKey): string
{
    return nav_url('contact') . '?projet=' . rawurlencode($serviceKey) . '#contact-form';
}

function whatsapp_link(array $site): string
{
    return 'https://wa.me/' . $site['whatsapp'];
}

function icon(string $name): string
{
    $paths = [
        'nav-home' => '<path d="m3 11 9-8 9 8M5 10v10h5v-6h4v6h5V10"/>',
        'nav-gallery' => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.5"/><path d="m5 17 5-4 3 2 3-3 3 3"/>',
        'nav-news' => '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 8h8M8 12h8m-8 4h5"/>',
        'arrow' => '<path d="M6 18 18 6M8 6h10v10"/>',
        'play' => '<path d="m8 5 12 7-12 7Z"/>',
        'next' => '<path d="M4 12h15m-6-6 6 6-6 6"/>',
        'previous' => '<path d="M20 12H5m6-6-6 6 6 6"/>',
        'menu' => '<path d="M4 8h16M4 16h16"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'minus' => '<path d="M5 12h14"/>',
        'megaphone' => '<path d="M4 10h5l9-4v12l-9-4H4zm4 4 2 5m11-9v4"/>',
        'people' => '<circle cx="9" cy="8" r="3"/><path d="M3 19v-1a6 6 0 0 1 12 0v1M16 5a3 3 0 0 1 0 6m1 3a5 5 0 0 1 4 5"/>',
        'spark' => '<path d="M12 2c0 6-4 10-10 10 6 0 10 4 10 10 0-6 4-10 10-10-6 0-10-4-10-10Z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
        'pin' => '<path d="M19 10c0 4.2-7 10-7 10s-7-5.8-7-10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2"/>',
        'target' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
        'social' => '<path d="M20 11.5a8 8 0 0 1-8 8 8.3 8.3 0 0 1-3.2-.6L4 20l1.1-4.3A8 8 0 1 1 20 11.5Z"/><path d="M8 12h8"/>',
    ];
    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
        . ($paths[$name] ?? $paths['spark']) . '</svg>';
}

function brand(array $site): string
{
    $logo = site_path('assets/images/Celebrity-House-logo.svg');

    return '<a class="brand" href="' . h(home_link('accueil')) . '" aria-label="' . h($site['name']) . '">'
        . '<img class="brand-logo" src="' . h($logo) . '" alt="" width="1304" height="796">'
        . '</a>';
}

function button_link(string $label, string $href, string $extraClass = ''): string
{
    return '<a class="button ' . h($extraClass) . '" href="' . h($href) . '">'
        . h($label) . icon('arrow') . '</a>';
}

function external_link(string $label, string $href, string $context = ''): string
{
    $contextHtml = $context === '' ? '' : '<span class="sr-only"> · ' . h($context) . '</span>';
    return '<a class="text-link" href="' . h($href) . '" target="_blank" rel="noopener noreferrer">'
        . h($label) . $contextHtml . icon('arrow') . '</a>';
}

function section_heading(array $heading, string $id, ?int $number = null, bool $primary = false): void
{
    $tag = $primary ? 'h1' : 'h2';
    ?>
    <div class="section-heading">
      <div>
        <p class="eyebrow"><?php if ($number !== null): ?><span aria-hidden="true"><?= h(sprintf('%02d', $number)) ?> /</span><?php endif; ?><?= h($heading['label']) ?></p>
        <<?= $tag ?> id="<?= h($id) ?>"><?= h($heading['title']) ?></<?= $tag ?>>
      </div>
      <?php if (isset($heading['description'])): ?><p><?= h($heading['description']) ?></p><?php endif; ?>
    </div>
    <?php
}

function image_tag(array $image, bool $hero = false): string
{
    $loading = $hero ? 'class="hero-photo" loading="eager" fetchpriority="high"' : 'loading="lazy"';
    $responsive = '';
    if (str_ends_with($image['src'], '.webp')) {
        $candidates = [];
        foreach ([480, 960] as $width) {
            $variant = substr($image['src'], 0, -5) . '-' . $width . '.webp';
            if ($width < $image['width'] && is_file(__DIR__ . '/../' . $variant)) {
                $candidates[] = site_path($variant) . ' ' . $width . 'w';
            }
        }
        if ($candidates !== []) {
            $candidates[] = site_path($image['src']) . ' ' . (int) $image['width'] . 'w';
            $sizes = $hero ? '100vw' : 'auto, (max-width: 700px) 100vw, 960px';
            $responsive = ' srcset="' . h(implode(', ', $candidates)) . '" sizes="' . $sizes . '"';
        }
    }
    return '<img src="' . h(site_path($image['src'])) . '" alt="' . h($image['alt'])
        . '" width="' . (int) $image['width'] . '" height="' . (int) $image['height']
        . '"' . $responsive . ' ' . $loading . ' decoding="async">';
}

function media(?array $image, string $icon, int $tone = 1, string $attributes = '', bool $photoOnly = false): void
{
    ?>
    <div class="media tone-<?= $tone ?><?= $photoOnly && $image !== null ? ' media--photo-only' : '' ?><?= !empty($image['showEntireImage']) ? ' media--uncropped' : '' ?>" <?= $attributes ?><?= $image === null ? ' aria-hidden="true"' : '' ?>>
      <?= $image === null ? icon($icon) : image_tag($image) ?>
      <?php if (!$photoOnly && !empty($image['note'])): ?><span class="photo-label"><?= h($image['note']) ?></span><?php endif; ?>
    </div>
    <?php
}

function photo_lightbox(array $ui, int $count): void
{
    ?>
    <dialog class="lightbox dark" aria-label="Aperçu des photos">
      <div class="dialog-bar">
        <p data-gallery-position aria-live="polite"<?= $count < 2 ? ' hidden' : '' ?>></p>
        <button class="icon-control lightbox-close" type="button" data-gallery-close aria-label="<?= h($ui['close']) ?>" autofocus><?= icon('close') ?></button>
      </div>
      <figure>
        <img class="lightbox-image" alt="" decoding="async">
        <figcaption class="lightbox-caption" data-gallery-caption hidden></figcaption>
      </figure>
      <?php if ($count > 1): ?>
        <div class="dialog-bar gallery-controls">
          <button class="icon-control" type="button" data-gallery-previous aria-label="<?= h($ui['previous']) ?>"><?= icon('previous') ?></button>
          <button class="icon-control" type="button" data-gallery-next aria-label="<?= h($ui['next']) ?>"><?= icon('next') ?></button>
        </div>
      <?php endif; ?>
    </dialog>
    <?php
}

function site_head(array $site, string $title, string $description, bool $home = false, bool $noIndex = false, ?string $projectSlug = null): void
{
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self'; media-src 'self'; font-src 'self'; connect-src 'self'; frame-src 'none'; object-src 'none'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
    $baseUrl = rtrim((string) $site['seo']['baseUrl'], '/');
    $page = $home ? '' : basename($_SERVER['SCRIPT_NAME']);
    $canonical = $baseUrl . '/' . $page;
    if ($projectSlug !== null) {
        $canonical .= '?projet=' . rawurlencode($projectSlug);
    }
    ?>
    <!doctype html>
    <html lang="fr"<?= $home && $site['hero']['image'] !== null ? ' data-home-opening data-home-ready data-home-locked' : '' ?>>
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="description" content="<?= h($description) ?>">
      <title><?= h($title) ?></title>
      <?php if ($noIndex): ?><meta name="robots" content="noindex"><?php endif; ?>
      <meta property="og:type" content="website">
      <meta property="og:locale" content="fr_ML">
      <meta property="og:site_name" content="<?= h($site['name']) ?>">
      <meta property="og:title" content="<?= h($title) ?>">
      <meta property="og:description" content="<?= h($description) ?>">
      <?php if (!$noIndex && $baseUrl !== ''): ?>
        <link rel="canonical" href="<?= h($canonical) ?>">
        <meta property="og:url" content="<?= h($canonical) ?>">
        <?php if ($site['seo']['image'] !== null): ?>
          <meta property="og:image" content="<?= h($baseUrl . '/' . ltrim($site['seo']['image'], '/')) ?>">
          <?php if ($site['seo']['imageAlt'] !== null): ?>
            <meta property="og:image:alt" content="<?= h($site['seo']['imageAlt']) ?>">
          <?php endif; ?>
        <?php endif; ?>
      <?php endif; ?>
      <meta name="theme-color" content="#0e0c09">
      <link rel="icon" href="<?= h(site_path('assets/images/favicon-celebrity.svg.svg')) ?>" type="image/svg+xml">
      <link rel="stylesheet" href="<?= h(site_path('assets/site.css') . '?v=' . filemtime(__DIR__ . '/../assets/site.css')) ?>">
      <?php if ($home): ?>
        <link rel="stylesheet" href="<?= h(site_path('assets/home-motion.css') . '?v=' . filemtime(__DIR__ . '/../assets/home-motion.css')) ?>">
      <?php endif; ?>
      <link rel="stylesheet" href="<?= h(site_path('assets/nav-gooey.css')) ?>">
      <script defer src="<?= h(site_path('assets/nav-gooey.js')) ?>"></script>
      <script defer src="<?= h(site_path('assets/site.js')) ?>"></script>
      <?php if ($home):
          $organization = [
              '@context' => 'https://schema.org',
              '@type' => 'LocalBusiness',
              'name' => $site['name'],
              'description' => $description,
              'address' => [
                  '@type' => 'PostalAddress', 'addressLocality' => $site['city'], 'addressCountry' => 'ML',
              ],
              'telephone' => '+' . $site['whatsapp'],
              'email' => $site['email'],
              'sameAs' => [$site['facebook'], $site['instagram']],
          ];
          if ($baseUrl !== '') {
              $organization['url'] = $baseUrl . '/';
          }
          ?>
          <script type="application/ld+json"><?= json_encode($organization, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_THROW_ON_ERROR) ?></script>
      <?php endif; ?>
    </head>
    <?php
}

function nav_links(array $site, bool $desktop = false): void
{
    $icons = [
        'accueil' => 'nav-home',
        'services' => 'megaphone',
        'realisations' => 'nav-gallery',
        'a-propos' => 'people',
        'actualites' => 'nav-news',
        'contact' => 'social',
    ];
    $page = pathinfo($_SERVER['SCRIPT_NAME'] ?? '/index.php', PATHINFO_FILENAME);
    $activePage = $page === 'index' ? 'accueil' : $page;

    if ($desktop) {
        ?>
        <svg class="nav-gooey-filter" aria-hidden="true" focusable="false">
          <defs>
            <filter id="chm-nav-liquid" x="-20%" y="-100%" width="140%" height="300%" color-interpolation-filters="sRGB">
              <feGaussianBlur in="SourceGraphic" stdDeviation="5" result="blur"/>
              <feColorMatrix in="blur" type="matrix"
                values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 23 -10" result="goo"/>
              <feComposite in="SourceGraphic" in2="goo" operator="atop"/>
            </filter>
          </defs>
        </svg>
        <span class="nav-gooey-layer" aria-hidden="true">
          <span class="nav-gooey-pill"></span>
        </span>
        <?php
    }

        foreach ($site['nav'] as $id => $label) {
        $href = nav_url($id);
        $current = $id === $activePage ? ' aria-current="page"' : '';

        echo '<a class="nav-item" data-nav-link="' . h($id) . '" href="'
            . h($href) . '"' . $current . '>'
            . icon($icons[$id] ?? 'spark') . '<span>' . h($label) . '</span></a>';
    }

    echo button_link($site['cta']['button'], 	nav_url('contact'));
}

function site_header(array $site): void
{
    $ui = $site['ui'];
    ?>
    <a class="skip-link" href="#contenu"><?= h($ui['skip']) ?></a>
    <header class="site-header">
      <div class="container header-inner">
        <?= brand($site) ?>
        <button class="menu-toggle icon-control" type="button" aria-controls="navigation-mobile" aria-expanded="false">
          <?= h($ui['menu']) ?><?= icon('menu') ?>
        </button>
          <nav class="nav" data-gooey-nav aria-label="<?= h($ui['navigation']) ?>">
          <?php nav_links($site, desktop: true); ?>
        </nav>
      </div>
    </header>
    <dialog class="mobile-menu" id="navigation-mobile" aria-label="<?= h($ui['navigation']) ?>">
      <div class="mobile-menu-head">
        <?= brand($site) ?>
        <button class="icon-control" type="button" data-close-menu aria-label="<?= h($ui['closeMenu']) ?>" autofocus><?= icon('close') ?></button>
      </div>
      <nav aria-label="<?= h($ui['navigation']) ?>"><?php nav_links($site); ?></nav>
    </dialog>
    <?php
}

function site_footer(array $site, bool $animatedSignature = true): void
{
    $ui = $site['ui'];
    $footer = $site['footer'];
    ?>
    <footer class="footer dark">
      <div class="container">
        <div class="footer-intro">
          <div class="footer-identity">
            <?= brand($site) ?>
            <p><?= h($footer['description']) ?></p>
          </div>

          <nav class="footer-project" aria-labelledby="footer-project-title">
            <h2 id="footer-project-title"><?= h($footer['projectCta']) ?></h2>
            <div class="actions">
              <?= button_link($site['cta']['button'], nav_url('contact') . '#contact-form') ?>
              <?= button_link($site['hero']['secondary'], nav_url('realisations'), 'button-outline') ?>
            </div>
          </nav>
        </div>

        <div class="footer-directory">
          <nav class="footer-group" aria-labelledby="footer-pages-title">
            <h2 id="footer-pages-title"><?= h($footer['explore']) ?></h2>
            <?php foreach ($site['nav'] as $id => $label): ?>
              <?php if ($id === 'actualites') continue; ?>
              <a href="<?= h(nav_url($id)) ?>"><?= h($label) ?></a>
            <?php endforeach; ?>
          </nav>

          <nav class="footer-group" aria-labelledby="footer-resources-title">
            <h2 id="footer-resources-title"><?= h($footer['resources']) ?></h2>
            <a href="<?= h(home_link('faq-title')) ?>"><?= h($footer['faq']) ?></a>
            <a href="<?= h(nav_url('contact') . '#contact-form') ?>"><?= h($site['cta']['button']) ?></a>
            <a href="<?= h(site_path('mentions-legales.php')) ?>"><?= h($site['legal']['title']) ?></a>
            <a href="<?= h(site_path('confidentialite.php')) ?>">Politique de confidentialité</a>
            <a href="<?= h(site_path('conditions-utilisation.php')) ?>"><?= h($site['terms']['title']) ?></a>
          </nav>

          <nav class="footer-group" aria-labelledby="footer-social-title">
            <h2 id="footer-social-title"><?= h($footer['social']) ?></h2>
            <?= external_link($ui['facebook'], $site['facebook']) ?>
            <?= external_link($ui['instagram'], $site['instagram']) ?>
          </nav>

          <section class="footer-contact" aria-labelledby="footer-contact-title">
            <h2 id="footer-contact-title"><?= h($footer['contact']) ?></h2>

            <address class="footer-group">
              <a href="<?= h(whatsapp_link($site)) ?>">
                <?= icon('social') ?>
                <span><?= h($ui['whatsapp'] . ' · ' . $site['whatsappDisplay']) ?></span>
              </a>
              <a href="<?= h('mailto:' . $site['email']) ?>">
                <?= icon('mail') ?><span><?= h($site['email']) ?></span>
              </a>
              <p><?= icon('pin') ?><span><?= h($site['city'] . ', ' . $site['country']) ?></span></p>
            </address>
          </section>
        </div>

        <div class="footer-signature" aria-hidden="true">
          <div class="footer-mask"<?= $animatedSignature ? ' data-footer-mask' : '' ?>>
            <span class="footer-mask__label"><?= h($site['brand'][0]) ?><span class="footer-mask__baseline"></span></span>

            <?php if ($animatedSignature): ?>
              <svg class="footer-mask__defs" width="0" height="0" focusable="false">
                <defs>
                  <clipPath id="footer-signature-letters" clipPathUnits="userSpaceOnUse"></clipPath>
                </defs>
              </svg>

              <span class="footer-mask__layer">
                <span class="footer-mask__clip">
                  <video class="footer-mask__video"
                    data-src="<?= h(site_path('assets/video/masked-heading.mp4')) ?>"
                    muted loop playsinline preload="none" disablepictureinpicture></video>
                </span>
              </span>
            <?php endif; ?>
          </div>
        </div>

        <div class="footer-bottom">
          <small>© <?= (int) $site['year'] ?> <?= h($site['name']) ?></small>
          <a href="#"><?= h($footer['backToTop']) ?> ↑</a>
        </div>
      </div>
    </footer>
    <?php
}
