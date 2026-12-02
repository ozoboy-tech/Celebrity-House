<?php

declare(strict_types=1);

require __DIR__ . '/templates/site.php';

$page = $site['newsHeading'];
$ui = $site['ui'];
site_head($site, $page['title'] . ' | ' . $site['name'], $page['description']);
?>
<body>
  <?php site_header($site); ?>

  <main class="news-page dark" id="contenu" tabindex="-1">
    <section class="container news-page__intro" aria-labelledby="actualites-title">
      <p class="eyebrow"><?= h($page['label']) ?></p>
      <h1 id="actualites-title"><?= h($page['title']) ?></h1>
      <p class="subtle"><?= h($page['description']) ?></p>
    </section>

    <section class="container news-page__feed" aria-label="Publications de l’agence">
      <?php foreach ($site['news'] as $index => $news): ?>
        <article class="news-card<?= $index === 0 ? ' news-page__featured' : '' ?>">
          <?php if ($news['image'] !== null): ?>
            <div class="news-card__media"><?= image_tag($news['image']) ?></div>
          <?php endif; ?>

          <div class="card-copy">
            <div class="news-page__meta">
              <time datetime="<?= h($news['date']) ?>"><?= h($news['dateLabel']) ?></time>
              <span class="news-page__category"><?= h($news['category']) ?></span>
            </div>

            <h2><?= h($news['title']) ?></h2>
            <p><?= h($news['description']) ?></p>

            <div class="news-page__links">
              <?php if (isset($news['projectSlug'], $site['projects'][$news['projectSlug']])): ?>
                <a class="text-link" href="<?= h(project_url($news['projectSlug'])) ?>">
                  Voir la fiche de réalisation
                  <span class="sr-only"> · <?= h($news['title']) ?></span>
                  <?= icon('arrow') ?>
                </a>
              <?php endif; ?>

              <?php if ($news['url'] !== null): ?>
                <?= external_link($ui['facebookPost'], $news['url'], $news['title']) ?>
              <?php elseif (isset($news['archive'])): ?>
                <?= external_link('Voir l’archive de la publication', $news['archive'], $news['title']) ?>
              <?php else: ?>
                <?= external_link($ui['facebookLink'], $site['facebook'], $news['title']) ?>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </section>

    <section class="container news-page__cta" aria-labelledby="news-cta-title">
      <div class="cta-band dark">
        <h2 id="news-cta-title"><?= h($site['cta']['title']) ?></h2>
        <?= button_link('Accéder au formulaire', nav_url('contact') . '#contact-form') ?>
      </div>
    </section>
  </main>

  <?php site_footer($site, animatedSignature: false); ?>
</body>
</html>
