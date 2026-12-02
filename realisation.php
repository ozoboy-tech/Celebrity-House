<?php

declare(strict_types=1);

require_once __DIR__ . '/templates/site.php';

$slug = $_GET['projet'] ?? '';
$project = is_string($slug) ? ($site['projects'][$slug] ?? null) : null;

if ($project === null) {
    require __DIR__ . '/404.php';
    return;
}

$service = $site['services'][$project['serviceKey']];
$video = $project['approvedMedia']['video'] ?? $project['video'];
$gallery = array_merge($project['gallery'], $project['approvedMedia']['photos'] ?? []);
site_head($site, $project['title'] . ' | ' . $site['name'], $project['description'], projectSlug: $slug);
?>
<body>
  <?php site_header($site); ?>

  <main class="section dark" id="contenu" tabindex="-1">
    <div class="container project-story" data-project-detail>
      <a class="text-link" href="<?= h(nav_url('realisations')) ?>">
        <?= icon('previous') ?> Toutes les réalisations
      </a>

      <div class="project-story__intro">
        <p class="eyebrow"><?= h($project['category']) ?></p>
        <h1><?= h($project['title']) ?></h1>
        <p><?= h($project['description']) ?></p>
      </div>

      <?php media($project['image'], $project['icon'], 2, photoOnly: true); ?>

      <section class="project-story__section" aria-labelledby="project-story-title">
        <h2 id="project-story-title">L’opération</h2>
        <p><?= h($project['story']) ?></p>
        <dl class="work-meta">
          <div>
            <dt><?= h($site['ui']['brand']) ?></dt>
            <dd><?= h($project['brand']) ?></dd>
          </div>
          <div>
            <dt><?= h($site['ui']['service']) ?></dt>
            <dd><?= h($service['title']) ?></dd>
          </div>
          <?php if ($project['client'] !== null): ?>
            <div>
              <dt><?= h($site['ui']['client']) ?></dt>
              <dd><?= h($project['client']) ?></dd>
            </div>
          <?php endif; ?>
        </dl>
      </section>

      <?php if ($gallery !== []): ?>
        <section class="project-story__section" aria-labelledby="project-gallery-title">
                   <h2 id="project-gallery-title"><?= h($project['galleryTitle'] ?? 'Photos de l’opération') ?></h2>
          <div class="grid grid-three project-photos">
            <?php foreach ($gallery as $photo): ?>
              <figure>
                <a href="<?= h(site_path($photo['src'])) ?>"
                   aria-label="<?= h('Agrandir la photo · ' . $photo['alt']) ?>">
                  <?= image_tag($photo) ?>
                </a>
                <?php if (!empty($photo['caption'])): ?>
                  <figcaption><?= h($photo['caption']) ?></figcaption>
                <?php endif; ?>
              </figure>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>

      <?php if ($video !== null || $project['url'] !== null): ?>
        <section class="project-story__section" aria-labelledby="project-video-title">
          <h2 id="project-video-title">Vidéo de l’opération</h2>
          <?php $preview = $project['image'] ?? $site['hero']['image']; ?>
          <a class="video-preview"
             <?php if ($video !== null): ?>
               href="<?= h(site_path($video['src'])) ?>" data-play-video
             <?php else: ?>
               href="<?= h($project['url']) ?>" data-external-video target="_blank" rel="noopener noreferrer"
             <?php endif; ?>>
            <?php if (!empty($video['poster'])): ?>
              <img src="<?= h(site_path($video['poster'])) ?>" alt="" loading="lazy" decoding="async">
            <?php elseif ($preview !== null): ?>
              <?= image_tag(array_merge($preview, ['alt' => ''])) ?>
            <?php endif; ?>
            <span><?= $video !== null ? 'Lire la vidéo' : 'Voir la vidéo sur Facebook' ?> <?= icon('arrow') ?></span>
          </a>
          <?php if ($video !== null): ?>
            <template data-video-player>
              <video class="project-video" controls playsinline preload="none" tabindex="0"
                     aria-label="<?= h($project['title']) ?>" src="<?= h(site_path($video['src'])) ?>">
                <?php if (!empty($video['captions'])): ?>
                  <track kind="captions" srclang="fr" label="Français" src="<?= h(site_path($video['captions'])) ?>">
                <?php endif; ?>
              </video>
            </template>
            <?php if (!empty($video['description'])): ?>
              <p><?= h($video['description']) ?></p>
            <?php endif; ?>
          <?php endif; ?>
          <?php if ($video !== null && $project['url'] !== null): ?>
            <?= external_link('Voir la vidéo sur Facebook', $project['url'], $project['title']) ?>
          <?php endif; ?>
        </section>
      <?php endif; ?>

      <div class="actions">
        <?= button_link('Demander une prestation similaire', nav_url('contact') . '?realisation=' . rawurlencode($slug) . '#contact-form') ?>
      </div>
    </div>
  </main>

  <?php site_footer($site); ?>
</body>
</html>
