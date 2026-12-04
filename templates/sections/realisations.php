<section class="section dark" id="realisations" aria-labelledby="realisations-title">
      <div class="container">
          <?php section_heading($site['workHeading'], 'realisations-title', null, $isSectionPage); ?>

          <div class="grid grid-three work-list">
            <?php foreach ($site['projects'] as $slug => $project): ?>
              <article class="work-card">
                <?php media($project['image'], $project['icon'], 2, photoOnly: true); ?>
                <div class="card-copy">
                  <span class="tag"><?= h($project['category']) ?></span>
                  <<?= $isSectionPage ? 'h2' : 'h3' ?>><?= h($project['title']) ?></<?= $isSectionPage ? 'h2' : 'h3' ?>>
                  <p><?= h($project['description']) ?></p>
                  <?php if (!empty($project['image']['caption'])): ?>
                    <p class="work-card__caption"><?= h($project['image']['caption']) ?></p>
                  <?php endif; ?>
                  <a class="text-link" href="<?= h(project_url($slug)) ?>">
                    Voir la réalisation
                    <span class="sr-only"> · <?= h($project['title']) ?></span>
                    <?= icon('arrow') ?>
                  </a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php if ($showGallery): ?>
          <section class="gallery-grid" aria-labelledby="gallery-title" data-gallery>
            <?php $galleryTitleTag = $isSectionPage ? 'h2' : 'h3'; ?>
            <<?= $galleryTitleTag ?> id="gallery-title"><?= h($site['galleryHeading']) ?></<?= $galleryTitleTag ?>>
            <div class="grid grid-three">
              <?php foreach ($site['gallery'] as $image): ?>
                <a href="<?= h(site_path($image['src'])) ?>" data-gallery-item data-caption="<?= h($image['caption']) ?>"
                   aria-label="<?= h($ui['viewImage'] . ' · ' . $image['alt']) ?>">
                  <?php media($image, 'spark', photoOnly: true); ?>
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
