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
  <script>
  (() => {
    const intro = document.querySelector('.chm-logo-intro');
    const svg = intro?.querySelector('svg');
    const navigation = performance.getEntriesByType('navigation')[0];

    if (!svg || navigation?.type !== 'reload'
        || !window.matchMedia('(prefers-reduced-motion: no-preference)').matches) return;

    const defs = svg.querySelector('defs');
    if (!defs) return;

    const traces = [
      ['toit', 'M358 271 566 187 744 323', 25, 60, 500],
      ['filet', 'M311 304 C456 271 658 308 784 369', 22, 370, 430],
      ['lettre-C', 'M310 316 276 352 C302 315 312 278 283 279 C249 278 211 316 195 352 C175 397 185 444 224 439 C250 437 279 412 300 392', 17, 520, 470],
      ['lettre-e-1', 'M311 399 C357 383 342 359 324 383 C308 398 291 433 319 429 C334 427 353 407 365 392', 15, 850, 210],
      ['lettre-l', 'M381 388 C406 370 451 321 453 288 C456 254 414 303 400 330 C380 367 360 420 376 431 C386 439 412 411 426 391', 19, 930, 295],
      ['lettre-e-2', 'M439 399 C483 382 469 359 450 383 C436 399 419 433 447 429 C462 427 479 408 490 392', 15, 1100, 210],
      ['lettre-b', 'M505 389 C542 362 574 319 585 285 C593 254 572 268 546 300 C520 332 496 383 502 414 C510 444 540 419 548 397 C556 377 532 373 540 387 C547 399 557 401 574 386', 19, 1200, 320],
      ['lettre-r', 'M566 395 C576 384 578 375 588 372 C563 389 597 379 585 397 C573 411 565 429 578 430 C595 433 612 407 624 391', 15, 1450, 220],
      ['lettre-i', 'M651 376 C645 394 628 421 630 429 C636 430 654 411 666 397', 13, 1560, 170],
      ['lettre-t', 'M693 341 C685 364 665 406 662 429 C679 423 698 402 709 391 M654 354 C642 375 674 371 710 361', 15, 1640, 215],
      ['lettre-y', 'M733 376 C717 390 702 432 718 429 C734 431 751 394 762 382 C753 409 738 467 717 503 C698 529 683 524 678 512', 16, 1720, 320],
    ];

    for (const [id, d, width, delay, duration] of traces) {
      const part = svg.querySelector('#' + id);
      if (!part) continue;

      const mask = document.createElementNS(svg.namespaceURI, 'mask');
      const line = document.createElementNS(svg.namespaceURI, 'path');

      mask.id = 'intro-mask-' + id;
      mask.setAttribute('maskUnits', 'userSpaceOnUse');
      mask.setAttribute('x', '156');
      mask.setAttribute('y', '153');
      mask.setAttribute('width', '652');
      mask.setAttribute('height', '398');

      line.setAttribute('d', d);
      line.setAttribute('pathLength', '1');
      line.setAttribute('fill', 'none');
      line.setAttribute('stroke', 'white');
      line.setAttribute('stroke-width', String(width));
      line.setAttribute('stroke-linecap', 'round');
      line.setAttribute('stroke-linejoin', 'round');
      line.classList.add('chm-logo-draw');
      line.style.setProperty('--delay', delay + 'ms');
      line.style.setProperty('--duration', duration + 'ms');

      mask.append(line);
      defs.append(mask);
      part.setAttribute('mask', 'url(#' + mask.id + ')');
    }

    const reveal = [
      ['fenetre-gauche', 390], ['fenetre-centrale', 455], ['fenetre-droite', 520],
      ['capitale-H', 1700], ['capitale-O', 1740], ['capitale-U', 1780],
      ['capitale-S', 1820], ['capitale-E', 1860],
    ];

    for (const [id, delay] of reveal) {
      const part = svg.querySelector('#' + id);
      if (!part) continue;
      part.classList.add('chm-logo-appear');
      part.style.setProperty('--delay', delay + 'ms');
    }

    intro.classList.add('is-playing');
  })();
  </script>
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