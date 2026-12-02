<?php

declare(strict_types=1);

require __DIR__ . '/templates/site.php';
$ui = $site['ui'];
$hero = $site['hero'];
$contact = $site['contact'];
$isSectionPage = false;
$sectionTitleTag = 'h2';
$stats = array_filter($site['stats'], static fn(array $stat): bool =>
    is_int($stat['value'] ?? null) && $stat['value'] >= 0 && trim($stat['label'] ?? '') !== ''
);
$showStats = $site['features']['stats'] && $stats !== [];
$showLogos = $site['features']['logos'] && $site['logos'] !== [];
$showTestimonials = $site['features']['testimonials'] && $site['testimonials'] !== [];
$showGallery = $site['features']['gallery'] && $site['gallery'] !== [];
site_head($site, $site['seo']['title'], $site['seo']['description'], home: true);
?>
<body>
  <div class="chm-logo-intro" aria-hidden="true">
    <?php
    $introLogo = __DIR__ . '/assets/images/Celebrity-House-logo.svg';
    if (is_readable($introLogo)) {
        readfile($introLogo);
    }
    ?>
  </div>
  <script defer src="<?= h(site_path('assets/home-intro.js')) ?>"></script>
  <?php site_header($site); ?>
  <main id="contenu" tabindex="-1">
    <section class="hero dark" id="accueil" aria-labelledby="hero-title">
      <div class="hero-stage">
      <div class="container hero-inner">
        <div class="hero-copy">
          <p class="eyebrow"><?= h($hero['label']) ?></p>
          <h1 id="hero-title"><?= h($hero['title']) ?> <em><?= h($hero['accent']) ?></em></h1>
          <p><?= h($hero['description']) ?></p>
          <div class="actions">
            <?= button_link($hero['primary'], nav_url('contact')) ?>
            <?= button_link($hero['secondary'], nav_url('realisations'), 'button-outline') ?>
          </div>
        </div>
        <div class="hero-art<?= $hero['image'] !== null ? ' has-hero-photo' : '' ?>">
          <?php if ($hero['image'] !== null): ?>
            <?= image_tag($hero['image'], hero: true) ?>
            <?php if (!empty($hero['image']['note'])): ?><span class="photo-label"><?= h($hero['image']['note']) ?></span><?php endif; ?>
          <?php endif; ?>
          <div class="art-label">
            <strong><?= h($hero['card']) ?></strong>
            <span><?= h($site['name']) ?></span>
          </div>
        </div>
      </div>
      </div>
    </section>


        <?php $featuredSlug = array_key_first($site['projects']); ?>
    <?php if ($featuredSlug !== null): ?>
      <?php $featured = $site['projects'][$featuredSlug]; ?>
      <section class="featured-project dark" aria-labelledby="featured-project-title">
        <div class="container featured-project__inner">
          <div>
            <p class="eyebrow">Sur le terrain</p>
            <h2 id="featured-project-title"><?= h($featured['title']) ?></h2>
          </div>
          <?= button_link('Voir la réalisation', project_url($featuredSlug), 'button-outline') ?>
        </div>
      </section>
    <?php endif; ?>
        
      <?php require __DIR__ . '/templates/sections/a-propos.php'; ?>
       
      	<?php require __DIR__ . '/templates/sections/services.php'; ?>
        <?php require __DIR__ . '/templates/sections/agence-details.php'; ?>


        <section class="section surface values-section" id="valeurs" aria-labelledby="values-title">
      <div class="container">
        <?php section_heading($site['valuesHeading'], 'values-title', 4); ?>

        <div class="values-grid">
          <?php foreach ($site['values'] as $value): ?>
            <article class="value-card" data-reveal>
              <div class="values-art" aria-hidden="true">
                <span class="icon-badge"><?= icon($value['icon']) ?></span>
              </div>

              <div class="values-copy">
                <h3><?= h($value['title']) ?></h3>
                <p><?= h($value['description']) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <?php require __DIR__ . '/templates/sections/realisations.php'; ?>

    <?php if ($showStats || $showLogos): ?>
      <section class="section" aria-labelledby="proof-title">
        <div class="container">
          <?php section_heading($site['proofHeading'], 'proof-title'); ?>
          <?php if ($showStats): ?>
            <ul class="grid grid-three stats-grid">
              <?php foreach ($stats as $stat): ?>
                <li>
                  <strong aria-hidden="true" data-count="<?= (int) $stat['value'] ?>"><?= h(number_format((int) $stat['value'], 0, ',', "\u{202F}")) ?></strong>
                  <span class="sr-only"><?= h(number_format((int) $stat['value'], 0, ',', "\u{202F}")) ?></span>
                  <?= h($stat['label']) ?>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
          <?php if ($showLogos): ?>
            <ul class="grid grid-three logo-grid">
              <?php foreach ($site['logos'] as $logo): ?><li><?= image_tag($logo) ?></li><?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      </section>
    <?php endif; ?>

    <?php if ($showTestimonials): ?>
      <section class="section surface" aria-labelledby="testimonials-title" data-carousel>
        <div class="container">
          <?php section_heading($site['testimonialsHeading'], 'testimonials-title'); ?>
          <div id="testimonials-slides">
            <?php foreach ($site['testimonials'] as $i => $testimonial): ?>
              <div class="carousel-slide" data-slide role="group" aria-label="<?= h($ui['testimonial'] . ' ' . ($i + 1) . ' / ' . count($site['testimonials'])) ?>">
                <figure>
                  <blockquote><p><?= h($testimonial['quote']) ?></p></blockquote>
                  <figcaption><?= h($testimonial['author']) ?></figcaption>
                </figure>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="carousel-controls" data-carousel-controls hidden>
            <button class="icon-control" type="button" data-previous aria-controls="testimonials-slides" aria-label="<?= h($ui['previous']) ?>"><?= icon('previous') ?></button>
            <button class="icon-control" type="button" data-next aria-controls="testimonials-slides" aria-label="<?= h($ui['next']) ?>"><?= icon('next') ?></button>
            <span data-carousel-position aria-live="polite" aria-atomic="true"></span>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <section class="section surface" aria-labelledby="faq-title">
      <div class="container faq-layout">
        <?php section_heading($site['faqHeading'], 'faq-title', 6); ?>
        <div class="faq">
          <?php foreach ($site['faq'] as $i => $item): $answerId = 'faq-answer-' . ($i + 1); ?>
            <details name="faq"<?= $i === 0 ? ' open' : '' ?>>
              <summary aria-controls="<?= $answerId ?>"><?= h($item['question']) ?><?= icon('plus') ?></summary>
              <div class="faq-answer" id="<?= $answerId ?>"><p><?= h($item['answer']) ?></p></div>
            </details>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="cta-wrap" aria-labelledby="cta-title">
      <div class="container">
        <div class="cta-band dark" data-reveal>
          <h2 id="cta-title"><?= h($site['cta']['title']) ?></h2>
          <?= button_link($site['cta']['button'], nav_url('contact')) ?>
        </div>
      </div>
    </section>

    	<?php require __DIR__ . '/templates/sections/contact.php'; ?>
  </main>

  <?php site_footer($site); ?>
</body>
</html>