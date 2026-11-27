<?php

declare(strict_types=1);

require __DIR__ . '/templates/site.php';

$page = $site['legal'];
site_head($site, $page['title'] . ' | ' . $site['name'], $page['description']);
?>
<body>
  <?php site_header($site); ?>
  <main class="section utility" id="contenu" tabindex="-1">
    <div class="container">
      <h1><?= h($page['title']) ?></h1>
      <?php foreach ($page['paragraphs'] as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?>
      <div class="actions">
        <?= button_link($site['contact']['direct'], whatsapp_link($site)) ?>
        <?= button_link($site['ui']['email'], 'mailto:' . $site['email']) ?>
      </div>
    </div>
  </main>
  <?php site_footer($site); ?>
</body>
</html>
