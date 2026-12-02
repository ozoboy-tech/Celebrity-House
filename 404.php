<?php

declare(strict_types=1);

http_response_code(404);
require_once __DIR__ . '/templates/site.php';

$page = $site['notFound'];
site_head($site, $page['title'] . ' | ' . $site['name'], $page['description'], noIndex: true);
?>
<body>
  <?php site_header($site); ?>
  <main class="section utility" id="contenu" tabindex="-1">
    <div class="container">
      <h1><?= h($page['title']) ?></h1>
      <p><?= h($page['description']) ?></p>
      <div class="actions"><?= button_link($page['button'], home_link('accueil')) ?></div>
    </div>
  </main>
  <?php site_footer($site); ?>
</body>
</html>
