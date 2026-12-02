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
            <section class="section dark" aria-labelledby="agency-profile-title">
        <div class="container project-story">
          <h2 id="agency-profile-title">L’équipe et les interventions</h2>

          <?php if ($site['agencyProfile']['photo'] !== null): ?>
            <?php $teamPhoto = $site['agencyProfile']['photo']; ?>
            <figure>
              <?= image_tag($teamPhoto) ?>
              <?php if (!empty($teamPhoto['caption'])): ?>
                <figcaption><?= h($teamPhoto['caption']) ?></figcaption>
              <?php endif; ?>
            </figure>
          <?php endif; ?>

          <div class="grid grid-three">
            <?php foreach ($site['agencyProfile']['facts'] as $fact): ?>
              <article class="work-card">
                <div class="card-copy">
                  <h3><?= h($fact['title']) ?></h3>
                  <p><?= h($fact['description']) ?></p>
                </div>
              </article>
            <?php endforeach; ?>
          </div>

          <div class="actions">
            <?= button_link('Présenter mon projet', nav_url('contact') . '#contact-form') ?>
          </div>
        </div>
      </section>
      <?php require __DIR__ . '/sections/agence-details.php'; ?>
    <?php endif; ?>
  </main>

  <?php site_footer($site); ?>
</body>
</html>