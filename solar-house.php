<?php

declare(strict_types=1);

require __DIR__ . '/templates/site.php';

$catalogue = require __DIR__ . '/solar-house/catalogue.php';
$shop = site_path('solar-house.php');
$cart = $shop . '?view=panier';
$catalogueUrl = $shop . '?view=catalogue';
$contactUrl = $shop . '?view=contact';
$parentUrl = getenv('SOLAR_PARENT_SITE_URL') ?: $site['seo']['baseUrl'];
if (!$parentUrl || !filter_var($parentUrl, FILTER_VALIDATE_URL)
    || !in_array(parse_url($parentUrl, PHP_URL_SCHEME), ['http', 'https'], true)) {
    $parentUrl = site_path();
}
$kit = $_GET['kit'] ?? null;
$view = $_GET['view'] ?? null;
$product = is_string($kit) ? ($catalogue[$kit] ?? null) : null;
$isDetail = $product !== null;
$isCart = $view === 'panier' && $kit === null;
$isCatalogue = $view === 'catalogue' && $kit === null;
$isContact = $view === 'contact' && $kit === null;
$isHome = $kit === null && !$isCart && !$isCatalogue && !$isContact;
$notFound = $kit !== null && $product === null;
if ($notFound) {
    http_response_code(404);
}
[$pageClass, $title, $description] = match (true) {
    $isCatalogue => ['list', 'Catalogue', 'Comparez les kits solaires Solar House, leurs usages, leurs puissances et leurs prix estimés TTC.'],
    $isContact => ['contact', 'Contact', 'Contactez Solar House pour un renseignement sur les kits solaires, une commande ou un devis.'],
    $isCart => ['cart', 'Votre panier', null],
    $isDetail => ['detail', $product['name'], $product['description']],
    $notFound => ['list', 'Kit introuvable', null],
    default => ['catalogue', 'Kits solaires', 'Découvrez Solar House, les kits solaires et les étapes pour choisir et commander votre équipement.'],
};
$homeHeroUrl = $isHome ? '#accueil-solar' : $shop . '#accueil-solar';
$fullFooter = !$isCart && !$notFound;

function solar_number(int $number): string
{
    return number_format($number, 0, ',', "\u{202F}");
}

function solar_power(array $power): string
{
    $range = solar_number($power['min']) . '–' . solar_number($power['max']) . ' W';
    return $power['custom'] ? 'Selon vos besoins' : $range;
}

function solar_price(array $product): string
{
    $estimate = $product['estimate'];
    return solar_number($estimate['min']) . '–' . solar_number($estimate['max']) . ' FCFA'
        . ($estimate['openEnded'] ? ' et plus' : '');
}

function solar_metrics(string $id, array $product): void
{
    $power = $product['power'];
    ?>
    <dl class="shop-metrics">
      <div>
        <dt>Puissance<?= $power['indicative'] ? ' indicative' : ' annoncée' ?></dt>
        <dd><?= h(solar_power($power)) ?></dd>
        <?php if ($power['custom']): ?>
          <dd class="shop-metric-note">Repère indicatif <?= h(solar_number($power['min'])) ?>–<?= h(solar_number($power['max'])) ?> W</dd>
        <?php endif; ?>
      </div>
      <div>
        <dt data-price-label="<?= h($id) ?>"><?= $product['quoteOnly'] ? 'Sur devis · estimation TTC' : 'Prix estimé TTC' ?></dt>
        <dd data-price="<?= h($id) ?>"><?= h(solar_price($product)) ?></dd>
        <dd class="shop-metric-note" data-reference="<?= h($id) ?>" hidden></dd>
      </div>
    </dl>
    <?php
}

$cartProducts = [];
foreach ($catalogue as $id => $entry) {
    $cartProducts[$id] = [
        'name' => $entry['name'],
        'estimatedPrice' => solar_price($entry),
        'url' => $shop . '?kit=' . rawurlencode($id),
    ];
    if ($isCart) {
        $power = $entry['power'];
        $cartProducts[$id]['power'] = ($power['indicative'] ? 'Puissance indicative' : 'Puissance annoncée')
            . ' · ' . solar_power($power);
        if ($power['custom']) {
            $cartProducts[$id]['power'] .= ' · Repère indicatif '
                . solar_number($power['min']) . '–' . solar_number($power['max']) . ' W';
        }
    }
}
$cartData = json_encode($cartProducts, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
$css = site_path('assets/solar-shop.css') . '?v=' . filemtime(__DIR__ . '/assets/solar-shop.css');
$js = site_path('assets/solar-shop.js') . '?v=' . filemtime(__DIR__ . '/assets/solar-shop.js');

header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self'; connect-src 'self'; object-src 'none'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Content-Type-Options: nosniff');
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php if ($description !== null): ?>
    <meta name="description" content="<?= h($description) ?>">
  <?php endif; ?>
  <?php if ($isCart || $isDetail || $notFound): ?>
    <meta name="robots" content="noindex">
  <?php endif; ?>
  <title><?= h($title) ?> | Solar House</title>
  <link rel="icon" href="<?= h(site_path('assets/images/favicon-celebrity.svg.svg')) ?>" type="image/svg+xml">
  <link rel="stylesheet" href="<?= h(site_path('assets/site.css')) ?>">
  <link rel="stylesheet" href="<?= h($css) ?>">
  <script defer src="<?= h($js) ?>"></script>
  <link rel="stylesheet" href="<?= h(site_path('assets/solar-catalogue.css') . '?v=' . filemtime(__DIR__ . '/assets/solar-catalogue.css')) ?>">
  <link rel="stylesheet" href="<?= h(site_path('assets/solar-footer.css') . '?v=' . filemtime(__DIR__ . '/assets/solar-footer.css')) ?>">
  <?php if ($fullFooter): ?>
    <script defer src="<?= h(site_path('assets/solar-footer.js') . '?v=' . filemtime(__DIR__ . '/assets/solar-footer.js')) ?>"></script>
  <?php endif; ?>
  <?php if ($isHome): ?>
    <script defer src="<?= h(site_path('assets/solar-hero-depth.js') . '?v=' . filemtime(__DIR__ . '/assets/solar-hero-depth.js')) ?>"></script>
  <?php elseif ($isContact): ?>
    <script defer src="<?= h(site_path('assets/solar-contact.js') . '?v=' . filemtime(__DIR__ . '/assets/solar-contact.js')) ?>"></script>
  <?php endif; ?>
</head>
<body class="solar-shop solar-shop--<?= h($pageClass) ?>" id="solar-top">
  <a class="skip-link" href="#contenu"><?= h($site['ui']['skip']) ?></a>
  <?php if (!$isHome): ?>
    <header class="shop-kit-nav-wrap">
      <?php require __DIR__ . '/templates/solar-shop-nav.php'; ?>
    </header>
  <?php endif; ?>

  <main class="<?= $isHome ? 'shop-main shop-main--catalogue' : 'container shop-main shop-main--' . h($pageClass) ?>" id="contenu" tabindex="-1" data-solar-shop
        data-endpoint="<?= h(site_path('solar-house-api.php')) ?>" data-products="<?= h($cartData) ?>">
    <?php if ($notFound): ?>
      <h1><?= h($title) ?></h1>
      <a class="shop-kit-back" href="<?= h($catalogueUrl) ?>">Voir le catalogue</a>
    <?php elseif ($isDetail): ?>
      <?php require __DIR__ . '/templates/solar-kit.php'; ?>
    <?php elseif ($isCart): ?>
      <?php require __DIR__ . '/templates/solar-cart.php'; ?>
    <?php elseif ($isCatalogue): ?>
      <?php require __DIR__ . '/templates/solar-catalogue.php'; ?>
    <?php elseif ($isContact): ?>
      <?php require __DIR__ . '/templates/solar-contact.php'; ?>
    <?php else: ?>
      <section class="shop-hero" id="accueil-solar" aria-labelledby="shop-title">
        <picture class="shop-hero-picture">
          <source media="(max-width: 819px) and (orientation: portrait)"
                  srcset="<?= h(site_path('assets/hero/solar-house-mobile.webp')) ?>"
                  data-depth-map="<?= h(site_path('assets/hero/hero-solar-depth-mobile.png')) ?>">
          <img src="<?= h(site_path('assets/hero/solar-house-desktop.webp')) ?>"
               data-depth-map="<?= h(site_path('assets/hero/hero-solar-depth.png')) ?>"
               width="1672" height="941" alt="" fetchpriority="high">
        </picture>
        <canvas class="shop-hero-depth" aria-hidden="true"></canvas>
        <?php require __DIR__ . '/templates/solar-shop-nav.php'; ?>
        <div class="shop-hero-copy">
          <div class="shop-hero-lead">
            <div>
              <h1 id="shop-title">Des kits solaires pour chaque besoin</h1>
              <p class="shop-hero-subtitle">Solar House, par Celebrity House Mali</p>
            </div>
            <a class="shop-hero-cta" href="<?= h($catalogueUrl) ?>">Voir les kits</a>
          </div>
          <div class="shop-hero-details">
            <p>Ménage, petite entreprise, école, centre de santé, exploitation agricole : choisissez le kit adapté à votre usage, ajoutez-le au panier et commandez. Le paiement se fait à la livraison.</p>
            <nav aria-label="Liens Solar House">
              <a href="#a-propos">À propos</a>
              <a href="#comment-commander">Comment commander</a>
              <a href="<?= h($contactUrl) ?>">Contact</a>
            </nav>
          </div>
        </div>
      </section>
      <section class="container shop-home-section" id="a-propos" aria-labelledby="shop-about-title">
        <div class="shop-home-line" data-shop-reveal>
          <h2 id="shop-about-title">À propos</h2>
          <div>
            <p>Solar House est la marque solaire de Celebrity House Mali. Elle est dirigée par la même personne et se consacre à l'équipement solaire : des kits pensés pour chaque usage, de la caméra autonome à l'exploitation agricole.</p>
            <a class="shop-kit-back" href="<?= h($parentUrl) ?>" target="_blank" rel="noopener">Celebrity House</a>
          </div>
        </div>
      </section>
      <section class="container shop-home-section" id="comment-commander" aria-labelledby="shop-how-title">
        <h2 id="shop-how-title" data-shop-reveal>Comment commander</h2>
        <dl>
          <?php foreach ([
              'Choisissez votre kit' => 'Parcourez le catalogue et ouvrez la fiche du kit adapté à votre usage.',
              'Ajoutez au panier' => 'Indiquez le nombre de kits et validez votre panier.',
              'Recevez votre reçu' => 'Votre commande est confirmée par un reçu.',
              'Payez à la livraison' => 'Le paiement se fait à la livraison. Si vous préférez payer directement, un numéro vous est transmis après la validation du panier.',
          ] as $step => $instruction): ?>
            <div class="shop-home-line" data-shop-reveal>
              <dt><?= h($step) ?></dt><dd><?= h($instruction) ?></dd>
            </div>
          <?php endforeach; ?>
        </dl>
        <a class="shop-kit-back" href="<?= h($catalogueUrl) ?>">Voir le catalogue</a>
      </section>
    <?php endif; ?>
  </main>
  <?php require __DIR__ . '/templates/solar-footer.php'; ?>
</body>
</html>
