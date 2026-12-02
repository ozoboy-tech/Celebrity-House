<?php

declare(strict_types=1);

require __DIR__ . '/templates/site.php';
$page = $site['terms'];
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
          <?php foreach ($paragraphs as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?>
        </section>
      <?php endforeach; ?>
    </div>
  </main>
  <?php site_footer($site); ?>
</body>
</html>
