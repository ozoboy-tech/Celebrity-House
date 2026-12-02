<?php

declare(strict_types=1);

require __DIR__ . '/templates/site.php';

$page = $site['privacy'];
site_head($site, $page['title'] . ' | ' . $site['name'], $page['description']);
?>
<body>
  <?php site_header($site); ?>

  <main class="section utility" id="contenu" tabindex="-1">
    <div class="container project-story">
      <h1><?= h($page['title']) ?></h1>

      <?php foreach ($page['sections'] as $heading => $paragraphs): ?>
        <section class="project-story__section">
          <h2><?= h($heading) ?></h2>
          <?php if ($heading === 'Conservation' && $page['retention'] !== ''): ?>
            <p><?= h($page['retention']) ?></p>
          <?php else: ?>
            <?php foreach ($paragraphs as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?>
          <?php endif; ?>
        </section>
      <?php endforeach; ?>

      <?php $hosting = array_filter($site['legal']['sections']['Hébergement'], static fn(string $value): bool => trim($value) !== ''); ?>
      <?php if ($hosting !== []): ?>
        <section class="project-story__section">
          <h2>Hébergement du site</h2>
          <dl class="legal-details">
            <?php foreach ($hosting as $label => $value): ?>
              <div><dt><?= h($label) ?></dt><dd><?= h($value) ?></dd></div>
            <?php endforeach; ?>
          </dl>
        </section>
      <?php endif; ?>
      <div class="actions">
        <?= button_link($site['ui']['email'], 'mailto:' . $site['email']) ?>
      </div>
    </div>
  </main>

  <?php site_footer($site); ?>
</body>
</html>