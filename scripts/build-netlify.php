<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$publicUrl = getenv('URL');
if ($publicUrl !== false && $publicUrl !== '') {
    define('SITE_BUILD_PUBLIC_URL', $publicUrl);
}

if (($argv[1] ?? '') === '--render') {
    // Isolate each PHP page so its globals, headers and functions are reset.
    $page = $argv[2];
    $_SERVER['SCRIPT_NAME'] = '/' . $page;
    parse_str($argv[3] ?? '', $_GET);
    require $root . '/' . $page;
    exit;
}

function renderPage(string $page, array $query = []): string
{
    $command = [PHP_BINARY, '-d', 'display_errors=stderr', '-d', 'error_reporting=-1', __FILE__, '--render', $page];
    if ($query !== []) {
        $command[] = http_build_query($query, encoding_type: PHP_QUERY_RFC3986);
    }

    $process = proc_open($command, [1 => ['pipe', 'w'], 2 => STDERR], $pipes);
    if (!is_resource($process)) {
        throw new RuntimeException("Impossible de lancer le rendu de {$page}.");
    }

    $html = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    if (proc_close($process) !== 0 || $html === false || trim($html) === '') {
        throw new RuntimeException("Le rendu de {$page} a échoué.");
    }

    return $html;
}

function outputPath(string $directory, string $file): string
{
    $destination = $directory . '/' . $file;
    $parent = dirname($destination);
    if (!is_dir($parent) && !mkdir($parent, 0777, true)) {
        throw new RuntimeException("Impossible de créer {$parent}.");
    }
    return $destination;
}

function writeOutput(string $directory, string $file, string $content): void
{
    if (file_put_contents(outputPath($directory, $file), $content) === false) {
        throw new RuntimeException("Impossible d’écrire {$file}.");
    }
}

$output = $root . DIRECTORY_SEPARATOR . 'netlify-public';
if (is_link($output) || (file_exists($output) && realpath($output) !== $output)) {
    throw new RuntimeException('Le dossier de sortie doit se trouver à la racine du dépôt.');
}
if (is_dir($output)) {
    $entries = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($output, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($entries as $entry) {
        $path = $entry->getPathname();
        if ($entry->isDir() && !$entry->isLink()) {
            if (realpath($path) !== $path || !rmdir($path)) {
                throw new RuntimeException("Impossible de nettoyer {$path}.");
            }
        } elseif (!unlink($path)) {
            throw new RuntimeException("Impossible de nettoyer {$path}.");
        }
    }
}

$site = require $root . '/content/site.php';
$routes = ['/index.php / 301'];
foreach (['index', '404', 'services', 'realisations', 'a-propos', 'actualites', 'contact', 'mentions-legales', 'confidentialite', 'conditions-utilisation'] as $page) {
    writeOutput($output, $page . '.html', renderPage($page . '.php'));
    if (!in_array($page, ['index', '404', 'contact'], true)) {
        $routes[] = "/{$page}.php /{$page}.html 200";
    }
}

foreach (array_keys($site['projects']) as $slug) {
    writeOutput($output, 'fiches/' . $slug . '.html', renderPage('realisation.php', ['projet' => $slug]));
    writeOutput($output, 'demandes/realisation/' . $slug . '.html', renderPage('contact.php', ['realisation' => $slug]));
    $routes[] = "/realisation.php projet={$slug} /fiches/{$slug}.html 200";
    $routes[] = "/contact.php realisation={$slug} /demandes/realisation/{$slug}.html 200";
}
foreach (array_keys($site['services']) as $key) {
    writeOutput($output, 'demandes/service/' . $key . '.html', renderPage('contact.php', ['projet' => $key]));
    $routes[] = "/contact.php projet={$key} /demandes/service/{$key}.html 200";
}

array_push(
    $routes,
    '/realisation.php /404.html 404',
    '/404.php /404.html 404',
    '/contact.php /contact.html 200'
);
writeOutput($output, '_redirects', implode("\n", $routes) . "\n");
writeOutput($output, 'robots.txt', renderPage('templates/seo.php', ['resource' => 'robots.txt']));
if ($site['seo']['baseUrl'] !== null) {
    writeOutput($output, 'sitemap.xml', renderPage('templates/seo.php', ['resource' => 'sitemap.xml']));
}

$assets = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root . '/assets', FilesystemIterator::SKIP_DOTS)
);
$staticExtensions = ['avif', 'css', 'gif', 'ico', 'jpeg', 'jpg', 'js', 'mjs', 'mp4', 'png', 'svg', 'txt', 'vtt', 'webm', 'webp', 'woff', 'woff2'];
foreach ($assets as $asset) {
    if (!$asset->isFile() || $asset->isLink() || !in_array(strtolower($asset->getExtension()), $staticExtensions, true)) {
        continue;
    }
    $file = 'assets/' . $assets->getSubPathname();
    if (!copy($asset->getPathname(), outputPath($output, $file))) {
        throw new RuntimeException("Impossible de copier {$file}.");
    }
}

echo "Site HTML généré dans netlify-public.\n";
