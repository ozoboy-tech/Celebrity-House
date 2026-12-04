<?php
$servicesHeading = [
    'label' => $site['servicesHeading']['label'],
    'title' => $site['servicesHeading']['description'],
];
?>
<section class="section dark<?= $isSectionPage ? ' services-page' : '' ?>" id="services" aria-labelledby="services-title">
      <div class="container">
        <?php section_heading($servicesHeading, 'services-title', $isSectionPage ? null : 2, $isSectionPage); ?>
        <?php if ($isSectionPage): ?>
          <nav class="services-index" aria-label="Accéder à un service">
            <?php foreach ($site['services'] as $key => $service): ?>
              <a href="#service-<?= h($key) ?>"><?= h($service['title']) ?><?= icon('next') ?></a>
            <?php endforeach; ?>
          </nav>

          <div class="service-details">
            <?php foreach ($site['services'] as $key => $service): ?>
              <article class="service-detail" id="service-<?= h($key) ?>" aria-labelledby="service-title-<?= h($key) ?>">
                <header class="service-detail__intro">
                  <span class="service-detail__icon" aria-hidden="true"><?= icon($service['icon']) ?></span>
                  <h2 id="service-title-<?= h($key) ?>"><?= h($service['title']) ?></h2>
                  <p><?= h($service['description']) ?></p>
                </header>

                <div class="service-detail__body">
                  <div>
                    <h3>Comment nous vous accompagnons</h3>
                    <ul class="service-detail__tasks">
                      <?php foreach ($service['actions'] as $action): ?>
                        <li><?= h($action) ?></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>

                  <div>
                    <h3>Ce que vous y gagnez</h3>
                    <p><?= h($service['benefit']) ?></p>
                  </div>

                  <div class="service-detail__example">
                    <h3><?= h($service['example']['title']) ?></h3>
                    <p><?= h($service['example']['text']) ?></p>
                    <?php foreach ($service['example']['sources'] ?? [] as $source): ?>
                      <?= external_link($source['label'], $source['url']) ?>
                    <?php endforeach; ?>
                  </div>

                  <?php if (!empty($service['relatedProjects'])): ?>
                    <div>
                      <h3>À découvrir aussi</h3>
                      <ul class="service-detail__tasks">
                        <?php foreach ($service['relatedProjects'] as $slug): ?>
                          <li>
                            <a class="text-link" href="<?= h(project_url($slug)) ?>">
                              <?= h($site['projects'][$slug]['title']) ?><?= icon('arrow') ?>
                            </a>
                          </li>
                        <?php endforeach; ?>
                      </ul>
                    </div>
                  <?php endif; ?>

                  <?php if (isset($service['reference'])): ?>
                    <?= external_link($service['reference']['label'], $service['reference']['url']) ?>
                  <?php endif; ?>

                  <a class="button" href="<?= h(service_contact_url($key)) ?>">
                    <?= h($ui['serviceCta']) ?>
                    <span class="sr-only"> · <?= h($service['title']) ?></span>
                    <?= icon('arrow') ?>
                  </a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="service-folder" data-service-folder>
            <button class="service-folder__art" type="button" data-folder-trigger
                    aria-expanded="false" aria-controls="metiers-fichiers" hidden>
              <span class="service-folder__back" aria-hidden="true"></span>
              <span class="service-folder__papers" aria-hidden="true"><span></span><span></span><span></span></span>
              <span class="service-folder__front">Métiers <?= icon('next') ?></span>
            </button>

            <div class="service-folder__drawer" id="metiers-fichiers">
              <div class="service-folder__tray">
                <div class="service-folder__files">
                  <?php foreach ($site['services'] as $key => $service): ?>
                    <details class="service-folder__card" name="metiers">
                      <summary class="service-folder__cover">
                        <span class="service-folder__badge" aria-hidden="true"><?= icon($service['icon']) ?></span>
                        <span class="service-folder__title"><?= h($service['title']) ?></span>
                        <span class="service-folder__chevron" aria-hidden="true"><?= icon('next') ?></span>
                      </summary>
                      <div class="service-folder__content">
                        <p><?= h($service['homeDescription']) ?></p>
                        <ul class="service-folder__tags">
                          <?php foreach ($service['tags'] as $tag): ?>
                            <li class="tag"><?= h($tag) ?></li>
                          <?php endforeach; ?>
                        </ul>
                        <a class="button" href="#contact" data-project="<?= h($key) ?>">
                          <?= h($ui['serviceCta']) ?>
                          <span class="sr-only"> · <?= h($service['title']) ?></span>
                          <?= icon('arrow') ?>
                        </a>
                      </div>
                    </details>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </section>
