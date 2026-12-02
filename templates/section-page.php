<?php

declare(strict_types=1);

require __DIR__ . '/site.php';

$ui = $site['ui'];
$contact = $site['contact'];
$showGallery = $site['features']['gallery'] && $site['gallery'] !== [];
$isSectionPage = true;
$sectionTitleTag = 'h1';

$page = [
    'services' => $site['servicesHeading'],
    'realisations' => $site['workHeading'],
    'a-propos' => $site['about'],
    'contact' => $contact,
][$section];

site_head($site, $site['nav'][$section] . ' | ' . $site['name'], $page['description']);
?>
<body>
  <?php site_header($site); ?>

  <main id="contenu" tabindex="-1">
    <?php require __DIR__ . '/sections/' . $section . '.php'; ?>

    <?php if ($section === 'a-propos'): ?>
      <?php require __DIR__ . '/sections/agence-page.php'; ?>
    <?php endif; ?>
  </main>

  <?php site_footer($site); ?>
</body>
</html>