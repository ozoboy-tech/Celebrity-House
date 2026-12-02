<?php

declare(strict_types=1);

require __DIR__ . '/templates/site.php';

$page = $site['legal'];
site_head($site, $page['title'] . ' | ' . $site['name'], $page['description']);
?>
<body>
  <?php site_header($site); ?>
  <main class="section utility" id="contenu" tabindex="-1">
    <div class="container project-story">
      <h1><?= h($page['title']) ?></h1>
      <?php foreach ($page['sections'] as $heading => $values): ?>
        <?php $values = array_filter($values, static fn(string $value): bool => trim($value) !== ''); ?>
        <?php if ($values === []) continue; ?>
        <section class="project-story__section">
          <h2><?= h($heading) ?></h2>
          <dl class="legal-details">
            <?php foreach ($values as $label => $value): ?>
              <div><dt><?= h($label) ?></dt><dd><?= h($value) ?></dd></div>
            <?php endforeach; ?>
          </dl>
        </section>
      <?php endforeach; ?>
      <div class="actions">
        <?= button_link($site['contact']['direct'], whatsapp_link($site)) ?>
        <?= button_link($site['ui']['email'], 'mailto:' . $site['email']) ?>
      </div>
    </div>
  </main>
  <?php site_footer($site); ?>
</body>
</html>
