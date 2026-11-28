<?php

declare(strict_types=1);

require __DIR__ . '/templates/site.php';
$ui = $site['ui'];
$hero = $site['hero'];
$contact = $site['contact'];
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
  <div class="home-opening-veil" aria-hidden="true">
    <div class="home-opening-brand">CELEBRITY HOUSE <span>MALI</span></div>
  </div>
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
            <?= button_link($hero['primary'], '#contact') ?>
            <?= button_link($hero['secondary'], '#realisations', 'button-outline') ?>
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
      <button class="opening-continue" type="button" hidden>
          Défiler pour découvrir <span aria-hidden="true">↓</span>
        </button>
      </div>
    </section>

        <div class="agency-band" id="a-propos">
      <div class="marquee">
        <div class="marquee-window">
          <div class="marquee-track">
            <?php foreach ([false, true] as $duplicate): ?>
              <ul class="marquee-list" <?= $duplicate ? 'aria-hidden="true"' : 'aria-label="' . h($ui['marquee']) . '"' ?>>
                <?php foreach ($site['marquee'] as $word): ?>
                  <li><?= h($word) ?><span aria-hidden="true">/</span></li>
                <?php endforeach; ?>
              </ul>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <section class="section about" aria-labelledby="about-title">
        <div class="container">
          <p class="eyebrow">
            <span aria-hidden="true">01 /</span><?= h($site['about']['label']) ?>
          </p>
          <div data-agency-scroll>
            <h2 class="editorial" id="about-title" data-agency-proximity>
              <?= h($site['about']['title']) ?>
            </h2>
            <p class="subtle"><?= h($site['about']['description']) ?></p>
          </div>
        </div>
      </section>
    </div>

        <section class="section dark" id="services" aria-labelledby="services-title">
      <div class="container">
        <?php section_heading($site['servicesHeading'], 'services-title', 2); ?>

        <div class="service-folder" data-service-folder data-reveal>
          <div class="service-folder__art" hidden>
            <div class="service-folder__back" aria-hidden="true"></div>

            <div class="service-folder__files" role="group" aria-label="Sélectionner un métier">
              <?php foreach ($site['services'] as $key => $service): ?>
                <button
                  class="service-folder__file"
                  type="button"
                  data-folder-file="<?= h($key) ?>"
                  aria-controls="metier-<?= h($key) ?>"
                  aria-pressed="false"
                >
                  <?= icon($service['icon']) ?>
                  <span><?= h($service['title']) ?></span>
                </button>
              <?php endforeach; ?>
            </div>

            <div class="service-folder__front" aria-hidden="true">
              <span>Métiers</span>
            </div>
          </div>

          <div class="service-folder__details">
            <?php foreach ($site['services'] as $key => $service): ?>
              <article
                class="service-folder__card"
                id="metier-<?= h($key) ?>"
                aria-labelledby="metier-titre-<?= h($key) ?>"
              >
                <h3 id="metier-titre-<?= h($key) ?>"><?= h($service['title']) ?></h3>
                <p><?= h($service['description']) ?></p>

                <a class="button" href="#contact" data-project="<?= h($key) ?>">
                  <?= h($ui['serviceCta']) ?>
                  <span class="sr-only"> · <?= h($service['title']) ?></span>
                  <?= icon('arrow') ?>
                </a>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <section class="section process dark" id="methode" aria-labelledby="process-title">
      <div class="container process-layout">
        <?php section_heading($site['processHeading'], 'process-title', 3); ?>
        <ol class="process-cards">
          <?php foreach ($site['process'] as $i => $step): ?>
            <li class="process-card" data-reveal>
              <span class="step" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
              <h3><?= h($step['title']) ?></h3>
              <p><?= h($step['description']) ?></p>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>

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

    <section class="section dark" id="realisations" aria-labelledby="realisations-title">
      <div class="container">
                <?php
        $workSlides = array_merge($site['projects'], $site['workExamples']);
        ?>
        <div class="work-swap" data-work-swap>
          <div class="work-swap__intro">
            <?php section_heading($site['workHeading'], 'realisations-title', 5); ?>
                        <p class="work-swap__hint" id="work-swap-help" hidden>
              Glissez la carte vers la gauche ou la droite. Au clavier, utilisez les flèches.
            </p>
            <p class="sr-only" data-swap-status role="status"></p>
          </div>

          <div class="work-swap__deck" data-swap-deck>
            <?php foreach ($workSlides as $index => $project): ?>
              <article class="work-card work-swap__card" data-swap-card>
                <?php media($project['image'], $project['icon'], 2); ?>
                <div class="card-copy">
                  <span class="tag"><?= h($project['category']) ?></span>
                  <h3><?= h($project['title']) ?></h3>
                  <p><?= h($project['description']) ?></p>
                  <?php if ($index < count($site['projects'])): ?>
                    <dl class="work-meta">
                      <div>
                        <dt><?= h($project['client'] !== null ? $ui['client'] : $ui['brand']) ?></dt>
                        <dd><?= h($project['client'] ?? $project['brand']) ?></dd>
                      </div>
                      <div>
                        <dt><?= h($ui['service']) ?></dt>
                        <dd><?= h($project['service']) ?></dd>
                      </div>
                    </dl>
                    <?= external_link(
                      $project['url'] !== null ? $ui['facebookPost'] : $ui['facebookLink'],
                      $project['url'] ?? $site['facebook'],
                      $project['title']
                    ) ?>
                  <?php endif; ?>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>

        <?php if ($showGallery): ?>
          <section class="gallery-grid" aria-labelledby="gallery-title" data-gallery>
            <h3 id="gallery-title"><?= h($site['galleryHeading']) ?></h3>
            <div class="grid grid-three">
              <?php foreach ($site['gallery'] as $image): ?>
                <a href="<?= h(site_path($image['src'])) ?>" data-gallery-item data-caption="<?= h($image['caption']) ?>"
                   aria-label="<?= h($ui['viewImage'] . ' · ' . $image['alt']) ?>">
                  <?php media($image, 'spark'); ?>
                </a>
              <?php endforeach; ?>
            </div>
            <dialog class="lightbox dark" aria-label="<?= h($site['galleryHeading']) ?>">
              <div class="dialog-bar">
                <p data-gallery-position aria-live="polite"></p>
                <button class="icon-control" type="button" data-gallery-close aria-label="<?= h($ui['close']) ?>" autofocus><?= icon('close') ?></button>
              </div>
              <figure>
                <img class="lightbox-image" alt="">
                <figcaption class="dialog-bar" data-gallery-caption></figcaption>
              </figure>
              <?php if (count($site['gallery']) > 1): ?>
                <div class="dialog-bar">
                  <div class="gallery-controls">
                    <button class="icon-control" type="button" data-gallery-previous aria-label="<?= h($ui['previous']) ?>"><?= icon('previous') ?></button>
                    <button class="icon-control" type="button" data-gallery-next aria-label="<?= h($ui['next']) ?>"><?= icon('next') ?></button>
                  </div>
                </div>
              <?php endif; ?>
            </dialog>
          </section>
        <?php endif; ?>
      </div>
    </section>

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
          <?= button_link($site['cta']['button'], '#contact') ?>
        </div>
      </div>
    </section>

    <section class="section contact-section dark" id="contact" aria-labelledby="contact-title">
      <div class="container contact-layout">
        <div class="contact-intro">
           <p class="eyebrow"><span aria-hidden="true">07 /</span><?= h($site['nav']['contact']) ?></p>
          <h2 id="contact-title"><?= h($contact['title']) ?></h2>
          <p class="subtle"><?= h($contact['description']) ?></p>
          <address class="contact-details">
            <p><strong><?= h($ui['whatsapp']) ?></strong><a href="<?= h(whatsapp_link($site)) ?>"><?= h($site['whatsappDisplay']) ?></a></p>
            <p><strong><?= h($ui['email']) ?></strong><a href="<?= h('mailto:' . $site['email']) ?>"><?= h($site['email']) ?></a></p>
            <p><strong><?= h($contact['place']) ?></strong><?= h($site['city'] . ', ' . $site['country']) ?></p>
            <?php if ($site['hours'] !== null): ?><p><strong><?= h($contact['hours']) ?></strong><?= h($site['hours']) ?></p><?php endif; ?>
          </address>
        </div>

                <?php $stepper = $contact['stepper']; ?>
        <form class="contact-form" id="contact-form" method="post"
          data-whatsapp="<?= h(whatsapp_link($site)) ?>"
          data-prefill="<?= h(json_encode($contact['prefill'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) ?>">

          <ol class="contact-stepper" aria-label="<?= h($stepper['label']) ?>" data-contact-progress hidden>
            <?php foreach ($stepper['steps'] as $index => $step): ?>
              <li>
                <span class="contact-stepper__number" aria-hidden="true">
                  <span class="contact-stepper__index"><?= $index + 1 ?></span>
                  <span class="contact-stepper__check">✓</span>
                </span>
                <span><?= h($step['label']) ?></span>
              </li>
            <?php endforeach; ?>
          </ol>

          <section class="contact-step" data-contact-step aria-labelledby="contact-step-project">
            <h3 id="contact-step-project" tabindex="-1"><?= h($stepper['steps'][0]['title']) ?></h3>

            <div class="field">
              <label for="project"><?= h($contact['fields']['project']) ?></label>
              <select id="project" name="project" required aria-describedby="project-error">
                <option value=""><?= h($contact['select']) ?></option>
                <?php foreach ($site['services'] as $key => $service): ?>
                  <option value="<?= h($key) ?>"><?= h($service['title']) ?></option>
                <?php endforeach; ?>
                <option value="autre"><?= h($contact['other']) ?></option>
              </select>
              <p class="field-error" id="project-error" hidden><?= h($contact['errors']['project']) ?></p>
            </div>

            <div class="field">
              <label for="message"><?= h($contact['fields']['message']) ?></label>
              <textarea id="message" name="message" required maxlength="1200" rows="4" aria-describedby="message-error"></textarea>
              <p class="field-error" id="message-error" hidden><?= h($contact['errors']['message']) ?></p>
            </div>
          </section>

          <section class="contact-step" data-contact-step aria-labelledby="contact-step-details">
            <h3 id="contact-step-details" tabindex="-1"><?= h($stepper['steps'][1]['title']) ?></h3>

            <div class="field">
              <label for="name"><?= h($contact['fields']['name']) ?></label>
              <input id="name" name="name" required maxlength="100" autocomplete="name" aria-describedby="name-error">
              <p class="field-error" id="name-error" hidden><?= h($contact['errors']['name']) ?></p>
            </div>

            <div class="field">
              <label for="phone"><?= h($contact['fields']['phone']) ?></label>
              <input id="phone" name="phone" type="tel" inputmode="tel" required maxlength="32" autocomplete="tel" aria-describedby="phone-error">
              <p class="field-error" id="phone-error" hidden><?= h($contact['errors']['phone']) ?></p>
            </div>
          </section>

          <section class="contact-step" data-contact-step aria-labelledby="contact-step-review" hidden>
            <h3 id="contact-step-review" tabindex="-1"><?= h($stepper['steps'][2]['title']) ?></h3>

            <dl class="contact-step__summary">
              <?php foreach (['project', 'message', 'name', 'phone'] as $name): ?>
                <div>
                  <dt><?= h($contact['prefill'][$name]) ?></dt>
                  <dd data-contact-value="<?= h($name) ?>"></dd>
                </div>
              <?php endforeach; ?>
            </dl>

            <p class="form-note" id="form-note"><?= h($contact['note']) ?></p>
          </section>

          <div class="contact-step__actions" data-contact-actions hidden>
            <button class="contact-step__back" type="button" data-contact-back hidden>
              <?= icon('previous') ?><?= h($stepper['back']) ?>
            </button>

            <button class="button" type="submit" disabled>
              <span data-contact-next><?= h($stepper['next']) ?></span>
              <span data-contact-finish hidden><?= h($stepper['finish']) ?></span>
              <?= icon('arrow') ?>
            </button>
          </div>

          <div class="contact-step__direct">
            <?= external_link($contact['direct'], whatsapp_link($site)) ?>
          </div>
        </form>
      </div>
    </section>
  </main>

  <?php site_footer($site); ?>
</body>
</html>