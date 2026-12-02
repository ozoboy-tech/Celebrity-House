<section class="section dark" id="realisations" aria-labelledby="realisations-title">
      <div class="container">
        <?php if ($isSectionPage): ?>
          <?php section_heading($site['workHeading'], 'realisations-title', null, true); ?>

          <div class="grid grid-three work-list">
            <?php foreach ($site['projects'] as $slug => $project): ?>
              <article class="work-card">
                <?php media($project['image'], $project['icon'], 2); ?>
                <div class="card-copy">
                  <span class="tag"><?= h($project['category']) ?></span>
                  <h2><?= h($project['title']) ?></h2>
                  <p><?= h($project['description']) ?></p>
                  <a class="text-link" href="<?= h(project_url($slug)) ?>">
                    Voir la réalisation
                    <span class="sr-only"> · <?= h($project['title']) ?></span>
                    <?= icon('arrow') ?>
                  </a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <?php $workSlides = array_merge($site['projects'], $site['workExamples']); ?>
        <div class="work-swap" data-work-swap>
          <div class="work-swap__intro">
            <?php section_heading($site['workHeading'], 'realisations-title', $isSectionPage ? null : 5, $isSectionPage); ?>
                        <p class="work-swap__hint" id="work-swap-help" hidden>
              Utilisez les boutons Précédent et Suivant, les flèches du clavier ou faites glisser la carte.
            </p>
            <p class="sr-only" data-swap-status role="status"></p>
                        <div class="actions" data-swap-controls hidden>
              <button class="button button-outline" type="button" data-swap-previous
                      aria-controls="work-swap-deck">
                <?= icon('previous') ?><?= h($ui['previous']) ?>
              </button>
              <button class="button button-outline" type="button" data-swap-next
                      aria-controls="work-swap-deck">
                <?= h($ui['next']) ?><?= icon('next') ?>
              </button>
            </div>
          </div>

          <div class="work-swap__deck" id="work-swap-deck" data-swap-deck>
            <?php foreach ($workSlides as $index => $project): ?>
              <article class="work-card work-swap__card" data-swap-card>
                <?php media($project['image'], $project['icon'], 2); ?>
                <div class="card-copy">
                  <span class="tag"><?= h($project['category']) ?></span>
                  <h3><?= h($project['title']) ?></h3>
                  <p><?= h($project['description']) ?></p>
                  <?php if (is_string($index)): ?>
                    <a class="text-link" href="<?= h(project_url($index)) ?>">
                      Voir la réalisation
                      <span class="sr-only"> · <?= h($project['title']) ?></span>
                      <?= icon('arrow') ?>
                    </a>
                  <?php endif; ?>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
         <?php endif; ?>
        <?php if ($showGallery): ?>
          <section class="gallery-grid" aria-labelledby="gallery-title" data-gallery>
            <?php $galleryTitleTag = $isSectionPage ? 'h2' : 'h3'; ?>
            <<?= $galleryTitleTag ?> id="gallery-title"><?= h($site['galleryHeading']) ?></<?= $galleryTitleTag ?>>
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