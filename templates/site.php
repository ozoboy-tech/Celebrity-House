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

function whatsapp_link(array $site): string
{
    return 'https://wa.me/' . $site['whatsapp'];
}

function icon(string $name): string
{
    $paths = [
        'arrow' => '<path d="M6 18 18 6M8 6h10v10"/>',
        'next' => '<path d="M4 12h15m-6-6 6 6-6 6"/>',
        'previous' => '<path d="M20 12H5m6-6-6 6 6 6"/>',
        'menu' => '<path d="M4 8h16M4 16h16"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'megaphone' => '<path d="M4 10h5l9-4v12l-9-4H4zm4 4 2 5m11-9v4"/>',
        'people' => '<circle cx="9" cy="8" r="3"/><path d="M3 19v-1a6 6 0 0 1 12 0v1M16 5a3 3 0 0 1 0 6m1 3a5 5 0 0 1 4 5"/>',
        'spark' => '<path d="M12 2c0 6-4 10-10 10 6 0 10 4 10 10 0-6 4-10 10-10-6 0-10-4-10-10Z"/>',
        'pin' => '<path d="M19 10c0 4.2-7 10-7 10s-7-5.8-7-10a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2"/>',
        'target' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
        'social' => '<path d="M20 11.5a8 8 0 0 1-8 8 8.3 8.3 0 0 1-3.2-.6L4 20l1.1-4.3A8 8 0 1 1 20 11.5Z"/><path d="M8 12h8"/>',
    ];
    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
        . ($paths[$name] ?? $paths['spark']) . '</svg>';
}

function brand(array $site): string
{
    return '<a class="brand" href="' . h(home_link('accueil')) . '">'
        . h($site['brand'][0]) . ' <span>' . h($site['brand'][1]) . '</span></a>';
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

function section_heading(array $heading, string $id, ?int $number = null): void
{
    ?>
    <div class="section-heading">
      <div>
        <p class="eyebrow"><?php if ($number !== null): ?><span aria-hidden="true"><?= h(sprintf('%02d', $number)) ?> /</span><?php endif; ?><?= h($heading['label']) ?></p>
        <h2 id="<?= h($id) ?>"><?= h($heading['title']) ?></h2>
      </div>
      <?php if (isset($heading['description'])): ?><p><?= h($heading['description']) ?></p><?php endif; ?>
    </div>
    <?php
}

function image_tag(array $image, bool $hero = false): string
{
    $loading = $hero ? 'class="hero-photo" loading="eager" fetchpriority="high"' : 'loading="lazy"';
    return '<img src="' . h(site_path($image['src'])) . '" alt="' . h($image['alt'])
        . '" width="' . (int) $image['width'] . '" height="' . (int) $image['height']
        . '" ' . $loading . ' decoding="async">';
}

function media(?array $image, string $icon, int $tone = 1, string $attributes = ''): void
{
    ?>
    <div class="media tone-<?= $tone ?>" <?= $attributes ?><?= $image === null ? ' aria-hidden="true"' : '' ?>>
      <?= $image === null ? icon($icon) : image_tag($image) ?>
      <?php if (!empty($image['note'])): ?><span class="photo-label"><?= h($image['note']) ?></span><?php endif; ?>
    </div>
    <?php
}

function site_head(array $site, string $title, string $description, bool $home = false, bool $noIndex = false): void
{
    $baseUrl = rtrim((string) $site['seo']['baseUrl'], '/');
    ?>
    <!doctype html>
    <html lang="fr">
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
      <?php if ($home && $baseUrl !== ''): ?>
        <link rel="canonical" href="<?= h($baseUrl . '/') ?>">
        <meta property="og:url" content="<?= h($baseUrl . '/') ?>">
        <?php if ($site['seo']['image'] !== null): ?>
          <meta property="og:image" content="<?= h($baseUrl . '/' . ltrim($site['seo']['image'], '/')) ?>">
          <?php if ($site['seo']['imageAlt'] !== null): ?>
            <meta property="og:image:alt" content="<?= h($site['seo']['imageAlt']) ?>">
          <?php endif; ?>
        <?php endif; ?>
      <?php endif; ?>
      <meta name="theme-color" content="#150e28">
      <link rel="icon" href="<?= h(site_path('assets/favicon.svg')) ?>" type="image/svg+xml">
      <link rel="stylesheet" href="<?= h(site_path('assets/site.css')) ?>">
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

function nav_links(array $site): void
{
    foreach ($site['nav'] as $id => $label) {
        echo '<a href="' . h(home_link($id)) . '">' . h($label) . '</a>';
    }
    echo button_link($site['cta']['button'], home_link('contact'));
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
        <nav class="nav" aria-label="<?= h($ui['navigation']) ?>"><?php nav_links($site); ?></nav>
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

function site_footer(array $site): void
{
    $ui = $site['ui'];
    ?>
    <footer class="footer dark">
      <div class="container">
        <div class="footer-grid">
          <div>
            <?= brand($site) ?>
            <p><?= h($site['footer']['description']) ?></p>
          </div>
          <div>
            <h2><?= h($site['footer']['explore']) ?></h2>
            <nav aria-label="<?= h($ui['footerNavigation']) ?>">
              <?php foreach ($site['nav'] as $id => $label): ?>
                <a href="<?= h(home_link($id)) ?>"><?= h($label) ?></a>
              <?php endforeach; ?>
            </nav>
          </div>
          <div>
            <h2><?= h($site['footer']['contact']) ?></h2>
            <div class="footer-links">
              <a href="<?= h(whatsapp_link($site)) ?>"><?= h($ui['whatsapp'] . ' · ' . $site['whatsappDisplay']) ?></a>
              <a href="<?= h('mailto:' . $site['email']) ?>"><?= h($site['email']) ?></a>
              <a href="<?= h($site['facebook']) ?>" target="_blank" rel="noopener noreferrer"><?= h($ui['facebook']) ?></a>
              <a href="<?= h($site['instagram']) ?>" target="_blank" rel="noopener noreferrer"><?= h($ui['instagram']) ?></a>
              <p><?= h($site['city'] . ', ' . $site['country']) ?></p>
            </div>
          </div>
        </div>
        <div class="footer-bottom">
          <p>© <?= (int) $site['year'] ?> <?= h($site['name']) ?></p>
          <a href="<?= h(site_path('mentions-legales.php')) ?>"><?= h($site['legal']['title']) ?></a>
        </div>
      </div>
    </footer>
    <?php
}
