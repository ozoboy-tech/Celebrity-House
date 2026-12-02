 <section class="section dark" id="services" aria-labelledby="services-title">
      <div class="container">
        <?php section_heading($site['servicesHeading'], 'services-title', $isSectionPage ? null : 2, $isSectionPage); ?>
          <div class="grid grid-three service-overview">
            <?php foreach ($site['services'] as $key => $service): ?>
              <article class="work-card" id="service-<?= h($key) ?>">
                <div class="card-copy">
                  <<?= $isSectionPage ? 'h2' : 'h3' ?>><?= h($service['title']) ?></<?= $isSectionPage ? 'h2' : 'h3' ?>>
                  <p><?= h($service['description']) ?></p>
                  <ul class="service-folder__tags" aria-label="Formats proposés">
                    <?php foreach ($service['tags'] as $tag): ?>
                      <li class="tag"><?= h($tag) ?></li>
                    <?php endforeach; ?>
                  </ul>
                  <p><?= h($service['scope']) ?></p>
                  <p><strong>Pour qui ?</strong> <?= h($service['audience']) ?></p>

                  <?php foreach ($site['projects'] as $slug => $project): ?>
                    <?php if ($project['serviceKey'] !== $key) continue; ?>
                    <a class="text-link" href="<?= h(project_url($slug)) ?>">
                      <?= h($project['title']) ?><?= icon('arrow') ?>
                    </a>
                  <?php endforeach; ?>

                  <a class="button" href="<?= h(service_contact_url($key)) ?>">
                    <?= h($ui['serviceCta']) ?>
                    <span class="sr-only"> · <?= h($service['title']) ?></span>
                    <?= icon('arrow') ?>
                  </a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
      </div>
    </section>
