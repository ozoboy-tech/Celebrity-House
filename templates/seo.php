<?php

declare(strict_types=1);

$site = require __DIR__ . '/../content/site.php';
$baseUrl = rtrim((string) $site['seo']['baseUrl'], '/');

if ($_GET['resource'] === 'robots.txt') {
    header('Content-Type: text/plain; charset=UTF-8');
    readfile(__DIR__ . '/../robots.txt');
    if ($baseUrl !== '') {
        echo "\nSitemap: ", $baseUrl, "/sitemap.xml\n";
    }
    return;
}

if ($baseUrl === '') {
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Le sitemap attend la configuration de l’URL publique.';
    return;
}

$paths = [''];
foreach (array_keys($site['nav']) as $page) {
    if ($page !== 'accueil') {
        $paths[] = $page . '.php';
    }
}
$paths[] = 'mentions-legales.php';
$paths[] = 'confidentialite.php';
$paths[] = 'conditions-utilisation.php';
foreach (array_keys($site['projects']) as $slug) {
    $paths[] = 'realisation.php?projet=' . rawurlencode($slug);
}

header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($paths as $path): ?>
  <url><loc><?= htmlspecialchars($baseUrl . '/' . $path, ENT_XML1 | ENT_QUOTES, 'UTF-8') ?></loc></url>
<?php endforeach; ?>
</urlset>
