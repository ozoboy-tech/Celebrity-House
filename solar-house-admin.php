<?php

declare(strict_types=1);

require __DIR__ . '/templates/site.php';
require __DIR__ . '/solar-house/backend.php';

function solar_admin_post(string $name): string
{
    $value = $_POST[$name] ?? '';
    if (!is_string($value)) {
        throw new InvalidArgumentException('Le formulaire contient une valeur invalide.');
    }
    return $value;
}

function solar_admin_redirect(string $url, string $message, bool $error = false): never
{
    $_SESSION['flash'] = ['message' => $message, 'error' => $error];
    header('Location: ' . $url, true, 303);
    exit;
}

function solar_admin_login_claim(PDO $db, string $client, int $now): bool
{
    $db->exec('CREATE TABLE IF NOT EXISTS solar_admin_logins (
        client TEXT PRIMARY KEY,
        attempts INTEGER NOT NULL,
        expires_at INTEGER NOT NULL
    )');
    $purge = $db->prepare('DELETE FROM solar_admin_logins WHERE expires_at <= :now');
    $purge->execute(['now' => $now]);
    $claim = $db->prepare(
        'INSERT INTO solar_admin_logins (client, attempts, expires_at) VALUES (:client, 1, :expires)
        ON CONFLICT(client) DO UPDATE SET attempts = attempts + 1 WHERE attempts < 5'
    );
    $claim->execute(['client' => $client, 'expires' => $now + 900]);
    return $claim->rowCount() === 1;
}

function solar_admin_write(PDO $db, callable $change): void
{
    $db->exec('BEGIN IMMEDIATE');
    try {
        $change($db);
        $db->exec('COMMIT');
    } catch (Throwable $error) {
        $db->exec('ROLLBACK');
        throw $error;
    }
}

function solar_admin_revision(array $product): string
{
    return hash('sha256', json_encode([
        $product['price'] ?? null,
        $product['reference'] ?? null,
        $product['stock'] ?? null,
        $product['delay'] ?? null,
    ], JSON_THROW_ON_ERROR));
}

function solar_admin_number(string $name, int $min, int $max, string $label): ?int
{
    $value = trim(solar_admin_post($name));
    if ($value === '') {
        return null;
    }
    $amount = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
    if (!ctype_digit($value) || $amount === false) {
        throw new InvalidArgumentException($label . ' doit être un nombre entier valide.');
    }
    return $amount;
}

function solar_admin_save_product(PDO $db, array $catalogue): void
{
    $id = solar_admin_post('product');
    if (!isset($catalogue[$id])) {
        throw new InvalidArgumentException('Ce kit est inconnu.');
    }
    $price = solar_admin_number('price', 1, 1000000000, 'Le prix');
    $stock = solar_admin_number('stock', 0, 1000000, 'Le stock');
    $reference = trim(solar_admin_post('configuration'));
    $delay = trim(solar_admin_post('delay'));
    if (mb_strlen($reference) > 120 || mb_strlen($delay) > 160
        || !mb_check_encoding($reference, 'UTF-8') || !mb_check_encoding($delay, 'UTF-8')) {
        throw new InvalidArgumentException('La référence ou le délai est trop long ou invalide.');
    }
    if (($price === null) !== ($reference === '')) {
        throw new InvalidArgumentException('Renseignez ensemble le prix exact et la référence de configuration.');
    }
    if ($catalogue[$id]['quoteOnly'] && $price !== null) {
        throw new InvalidArgumentException('Ce kit est traité sur devis.');
    }
    $revision = solar_admin_post('revision');
    solar_admin_write($db, static function (PDO $db) use ($id, $revision, $price, $stock, $reference, $delay): void {
        $read = $db->prepare('SELECT price, reference, stock, delay FROM solar_products WHERE id = :id');
        $read->execute(['id' => $id]);
        $product = $read->fetch(PDO::FETCH_ASSOC) ?: [];
        $read->closeCursor();
        if (!hash_equals(solar_admin_revision($product), $revision)) {
            throw new DomainException('Ce kit a changé depuis l’ouverture de la page. Vérifiez ses valeurs avant de réessayer.');
        }
        $save = $db->prepare(
            'INSERT INTO solar_products (id, price, reference, stock, delay)
            VALUES (:id, :price, :reference, :stock, :delay)
            ON CONFLICT(id) DO UPDATE SET
                price = excluded.price, reference = excluded.reference,
                stock = excluded.stock, delay = excluded.delay'
        );
        $save->execute([
            'id' => $id,
            'price' => $price,
            'reference' => $reference !== '' ? $reference : null,
            'stock' => $stock,
            'delay' => $delay !== '' ? $delay : null,
        ]);
    });
}

function solar_admin_transitions(string $kind, string $status): array
{
    if ($kind === 'request') {
        return $status === 'received' ? ['fulfilled' => 'Clore la demande', 'cancelled' => 'Annuler la demande'] : [];
    }
    return match ($status) {
        'received', 'pending_payment' => ['paid' => 'Confirmer l’encaissement', 'cancelled' => 'Annuler la commande'],
        'paid' => ['fulfilled' => 'Marquer comme livrée'],
        default => [],
    };
}

function solar_admin_change_status(PDO $db): void
{
    $reference = solar_admin_post('order');
    $expected = solar_admin_post('current_status');
    $next = solar_admin_post('status');
    if (preg_match('/^[A-Za-z0-9-]{1,80}$/D', $reference) !== 1) {
        throw new InvalidArgumentException('La référence est invalide.');
    }
    solar_admin_write($db, static function (PDO $db) use ($reference, $expected, $next): void {
        $read = $db->prepare('SELECT kind, status, items FROM solar_orders WHERE reference = :reference');
        $read->execute(['reference' => $reference]);
        $order = $read->fetch(PDO::FETCH_ASSOC);
        $read->closeCursor();
        if (!$order || $order['status'] !== $expected
            || !isset(solar_admin_transitions($order['kind'], $order['status'])[$next])) {
            throw new DomainException('Ce changement de statut n’est plus disponible.');
        }

        if ($order['kind'] === 'order' && $next === 'cancelled') {
            $release = $db->prepare('UPDATE solar_products SET stock = stock + :count WHERE id = :id AND stock IS NOT NULL');
            foreach (json_decode($order['items'], true, flags: JSON_THROW_ON_ERROR) as $item) {
                $release->execute(['count' => $item['quantity'], 'id' => $item['id']]);
            }
        }

        $update = $db->prepare('UPDATE solar_orders SET status = :status WHERE reference = :reference');
        $update->execute(['status' => $next, 'reference' => $reference]);
    });
}

function solar_admin_fcfa(?int $amount): string
{
    return $amount === null ? 'À confirmer' : number_format($amount, 0, ',', "\u{202F}") . ' FCFA';
}

header('Cache-Control: private, no-store');
header('X-Robots-Tag: noindex');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($method, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
    exit;
}

$adminUrl = site_path('solar-house-admin.php');
$pageNumber = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000000]]) ?: 1;
$currentUrl = $adminUrl . ($pageNumber > 1 ? '?page=' . $pageNumber : '');
$passwordHash = getenv('SOLAR_ADMIN_PASSWORD_HASH');
$configured = is_string($passwordHash) && password_get_info($passwordHash)['algoName'] !== 'unknown';
$authenticated = false;
$notice = null;
$products = [];
$orders = [];
$hasNextPage = false;

if ($configured) {
    $https = !empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off';
    session_name('solar_house_admin');
    session_cache_limiter('');
    $configured = @session_start([
        'use_strict_mode' => 1,
        'use_only_cookies' => 1,
        'cookie_httponly' => 1,
        'cookie_secure' => $https,
        'cookie_samesite' => 'Strict',
        'cookie_path' => $adminUrl,
    ]);
}

if (!$configured) {
    http_response_code(503);
    $notice = ['message' => 'L’espace d’administration est indisponible.', 'error' => true];
} else {
    $proof = hash('sha256', $passwordHash);
    $now = time();
    if (isset($_SESSION['proof'])) {
        if (!hash_equals($proof, $_SESSION['proof']) || $now - $_SESSION['seen'] > 1800) {
            session_regenerate_id(true);
            $_SESSION = [];
        } else {
            $authenticated = true;
            $_SESSION['seen'] = $now;
        }
    }
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    $csrf = $_SESSION['csrf'];
    $notice = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    try {
        if ($method === 'POST') {
            if (!hash_equals($csrf, solar_admin_post('csrf'))) {
                http_response_code(403);
                $notice = ['message' => 'Ce formulaire a expiré. Réessayez depuis cette page.', 'error' => true];
            } elseif (!$authenticated && solar_admin_post('action') === 'login') {
                $db = solar_db();
                $client = hash_hmac('sha256', $_SERVER['REMOTE_ADDR'] ?? '', $passwordHash);
                if (!solar_admin_login_claim($db, $client, $now)) {
                    header('Retry-After: 900');
                    http_response_code(429);
                    $notice = ['message' => 'Trop de tentatives. Réessayez dans quinze minutes.', 'error' => true];
                } else {
                    $password = solar_admin_post('password');
                    if (strlen($password) <= 1024 && password_verify($password, $passwordHash)) {
                        session_regenerate_id(true);
                        $_SESSION = ['proof' => $proof, 'seen' => $now, 'csrf' => bin2hex(random_bytes(32))];
                        solar_admin_redirect($adminUrl, 'Connexion réussie.');
                    }
                    solar_admin_redirect($adminUrl, 'Le mot de passe est incorrect.', true);
                }
            } elseif (!$authenticated) {
                http_response_code(403);
                $notice = ['message' => 'Connectez-vous pour effectuer cette action.', 'error' => true];
            } else {
                $action = solar_admin_post('action');
                if ($action === 'logout') {
                    session_regenerate_id(true);
                    $_SESSION = ['csrf' => bin2hex(random_bytes(32))];
                    solar_admin_redirect($adminUrl, 'Vous êtes déconnecté.');
                }
                $catalogue = require __DIR__ . '/solar-house/catalogue.php';
                $db = solar_db();
                if ($action === 'save-product') {
                    solar_admin_save_product($db, $catalogue);
                    solar_admin_redirect($currentUrl, 'Le kit a été mis à jour.');
                }
                if ($action === 'change-status') {
                    solar_admin_change_status($db);
                    solar_admin_redirect($currentUrl, 'Le statut a été mis à jour.');
                }
                throw new InvalidArgumentException('Cette action est inconnue.');
            }
        }

        if ($authenticated) {
            $catalogue = require __DIR__ . '/solar-house/catalogue.php';
            $db = solar_db();
            $products = $db->query('SELECT id, price, reference, stock, delay FROM solar_products')->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
            $list = $db->prepare(
                'SELECT reference, kind, payment, status, created_at, items, customer, subtotal, delivery, total
                FROM solar_orders ORDER BY created_at DESC, reference DESC LIMIT 26 OFFSET :offset'
            );
            $list->bindValue('offset', ($pageNumber - 1) * 25, PDO::PARAM_INT);
            $list->execute();
            $orders = $list->fetchAll(PDO::FETCH_ASSOC);
            $hasNextPage = count($orders) > 25;
            if ($hasNextPage) {
                array_pop($orders);
            }
            foreach ($orders as &$order) {
                $order['items'] = json_decode($order['items'], true, flags: JSON_THROW_ON_ERROR);
                $order['customer'] = json_decode($order['customer'], true, flags: JSON_THROW_ON_ERROR);
                $order['date_label'] = (new DateTimeImmutable($order['created_at']))->format('d/m/Y à H:i') . ' UTC';
            }
            unset($order);
        }
    } catch (InvalidArgumentException | DomainException $error) {
        solar_admin_redirect($currentUrl, $error->getMessage(), true);
    } catch (Throwable $error) {
        error_log('Solar House admin: ' . $error::class);
        http_response_code(503);
        $notice = ['message' => 'L’espace d’administration est momentanément indisponible.', 'error' => true];
        $authenticated = false;
    }
    session_write_close();
}

$labels = [
    'pending_payment' => 'En attente de paiement',
    'paid' => 'Paiement confirmé',
    'fulfilled' => 'Livrée',
    'cancelled' => 'Annulée',
];
header("Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'none'; img-src 'self'; object-src 'none'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
$adminStyles = 'assets/solar-admin.css';
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Administration Solar House</title>
  <link rel="icon" href="<?= h(site_path('assets/images/favicon-celebrity.svg.svg')) ?>" type="image/svg+xml">
  <link rel="stylesheet" href="<?= h(site_path('assets/site.css')) ?>">
  <link rel="stylesheet" href="<?= h(site_path($adminStyles) . '?v=' . filemtime(__DIR__ . '/' . $adminStyles)) ?>">
</head>
<body class="solar-admin">
  <a class="skip-link" href="#contenu"><?= h($site['ui']['skip']) ?></a>
  <header class="admin-top">
    <div class="admin-shell admin-top__inner">
      <a class="admin-brand" href="<?= h($adminUrl) ?>"><?= icon('spark') ?> Solar House</a>
      <div class="admin-top__actions">
        <a class="admin-link" href="<?= h(site_path('solar-house.php')) ?>">Voir la boutique <?= icon('arrow') ?></a>
        <?php if ($authenticated): ?>
          <form method="post" action="<?= h($adminUrl) ?>">
            <input type="hidden" name="action" value="logout">
            <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
            <button type="submit" class="admin-button admin-button--quiet">Se déconnecter</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </header>
  <main class="admin-shell admin-main<?= $authenticated ? '' : ' admin-main--login' ?>" id="contenu" tabindex="-1">
    <div class="admin-heading">
      <h1>Administration</h1>
      <?php if ($authenticated): ?>
        <nav class="admin-jump" aria-label="Sections du panel">
          <a href="#admin-kits">Prix et stocks</a>
          <a href="#admin-orders">Commandes et demandes</a>
        </nav>
      <?php endif; ?>
    </div>
    <?php if ($notice !== null): ?>
      <p class="admin-notice<?= $notice['error'] ? ' admin-notice--error' : '' ?>" role="<?= $notice['error'] ? 'alert' : 'status' ?>"><?= h($notice['message']) ?></p>
    <?php endif; ?>
    <?php if ($configured && !$authenticated): ?>
        <form class="admin-panel admin-login" method="post" action="<?= h($adminUrl) ?>">
          <input type="hidden" name="action" value="login">
          <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
          <div class="admin-field">
            <label for="admin-password">Mot de passe administrateur</label>
            <input type="password" name="password" id="admin-password" maxlength="1024" autocomplete="current-password" required>
          </div>
          <button type="submit" class="admin-button">Se connecter</button>
        </form>
      <?php elseif ($authenticated): ?>
        <section class="admin-panel" aria-labelledby="admin-kits">
          <div class="admin-panel__head">
            <h2 id="admin-kits">Prix et stocks des kits</h2>
            <p>Indiquez le prix TTC de la configuration et le stock restant après réservation. Le délai est communiqué au client si la quantité demandée est indisponible.</p>
          </div>
          <div class="admin-list">
            <?php foreach ($catalogue as $id => $kit):
                $product = $products[$id] ?? [];
            ?>
              <details class="admin-entry">
                <summary>
                  <span class="admin-entry__title"><?= h($kit['name']) ?></span>
                  <span class="admin-entry__stats">
                    <span><?= $kit['quoteOnly'] ? 'Sur devis' : h(solar_admin_fcfa($product['price'] ?? null)) ?></span>
                    <span><?= isset($product['stock']) ? h((string) $product['stock'] . ' en stock') : 'Stock à renseigner' ?></span>
                  </span>
                  <?= icon('plus') ?>
                </summary>
                <div class="admin-entry__body">
                  <form class="admin-form" method="post" action="<?= h($currentUrl) ?>">
                    <input type="hidden" name="action" value="save-product">
                    <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
                    <input type="hidden" name="product" value="<?= h($id) ?>">
                    <input type="hidden" name="revision" value="<?= h(solar_admin_revision($product)) ?>">
                    <?php if (!$kit['quoteOnly']): ?>
                      <div class="admin-field">
                        <label for="<?= h($id) ?>-price">Prix TTC (FCFA)</label>
                        <input type="number" min="1" max="1000000000" step="1" inputmode="numeric"
                               id="<?= h($id) ?>-price" name="price" value="<?= h((string) ($product['price'] ?? '')) ?>">
                      </div>
                      <div class="admin-field">
                        <label for="<?= h($id) ?>-configuration">Référence de la configuration</label>
                        <input id="<?= h($id) ?>-configuration" name="configuration" maxlength="120"
                               value="<?= h($product['reference'] ?? '') ?>">
                      </div>
                    <?php endif; ?>
                    <div class="admin-field">
                      <label for="<?= h($id) ?>-stock">Stock interne</label>
                      <input type="number" min="0" max="1000000" step="1" inputmode="numeric"
                             id="<?= h($id) ?>-stock" name="stock" value="<?= h((string) ($product['stock'] ?? '')) ?>">
                    </div>
                    <div class="admin-field">
                      <label for="<?= h($id) ?>-delay">Délai de disponibilité</label>
                      <input id="<?= h($id) ?>-delay" name="delay" maxlength="160" value="<?= h($product['delay'] ?? '') ?>">
                    </div>
                    <div class="admin-form__actions"><button type="submit" class="admin-button">Enregistrer le kit</button></div>
                  </form>
                </div>
              </details>
            <?php endforeach; ?>
          </div>
        </section>

        <section class="admin-panel" aria-labelledby="admin-orders">
          <div class="admin-panel__head">
            <h2 id="admin-orders">Commandes et demandes</h2>
          </div>
          <?php if ($orders === []): ?>
            <p class="admin-empty">Aucune commande ou demande sur cette page.</p>
          <?php endif; ?>
          <div class="admin-list">
            <?php foreach ($orders as $order):
                $kind = $order['kind'] === 'request' ? 'Demande' : 'Commande';
                $status = match ([$order['kind'], $order['status']]) {
                    ['request', 'fulfilled'] => 'Clôturée',
                    ['request', 'received'] => 'Demande reçue',
                    ['order', 'received'] => 'Commande enregistrée',
                    default => $labels[$order['status']] ?? 'Statut indisponible',
                };
                $customer = $order['customer'];
                $actions = solar_admin_transitions($order['kind'], $order['status']);
            ?>
              <details class="admin-entry">
                <summary>
                  <span class="admin-entry__title"><?= h($kind . ' ' . $order['reference']) ?></span>
                  <span class="admin-entry__stats"><span><?= h($status) ?></span></span>
                  <?= icon('plus') ?>
                </summary>
                <div class="admin-entry__body admin-order">
                  <dl class="admin-order__meta">
                    <div><dt>Date</dt><dd><time datetime="<?= h($order['created_at']) ?>"><?= h($order['date_label']) ?></time></dd></div>
                    <div><dt>Client</dt><dd><?= h($customer['name']) ?></dd></div>
                    <div><dt>Téléphone</dt><dd><?= h($customer['phone']) ?></dd></div>
                    <?php if (!empty($customer['email'])): ?>
                      <div><dt>E-mail</dt><dd><?= h($customer['email']) ?></dd></div>
                    <?php endif; ?>
                    <div><dt>Livraison</dt><dd><?= h($customer['address']) ?>, <?= h($customer['city']) ?></dd></div>
                    <?php if ($order['kind'] === 'order'): ?>
                      <div><dt>Paiement</dt><dd><?= $order['payment'] === 'direct' ? 'Paiement direct' : 'Paiement à la livraison' ?></dd></div>
                      <div><dt>Sous-total</dt><dd><?= h(solar_admin_fcfa($order['subtotal'])) ?></dd></div>
                      <div><dt>Frais de livraison</dt><dd><?= h(solar_admin_fcfa($order['delivery'])) ?></dd></div>
                      <div><dt>Total</dt><dd><?= h(solar_admin_fcfa($order['total'])) ?></dd></div>
                    <?php endif; ?>
                  </dl>
                  <ul>
                    <?php foreach ($order['items'] as $item): ?>
                      <li>
                        <?= h($item['name']) ?> × <?= (int) $item['quantity'] ?>
                        <?php if (!empty($item['reference'])): ?> · <?= h($item['reference']) ?><?php endif; ?>
                        <?php if ($item['lineTotal'] !== null): ?>
                          · <?= h(solar_admin_fcfa($item['unitPrice'])) ?> l’unité · <?= h(solar_admin_fcfa($item['lineTotal'])) ?>
                        <?php endif; ?>
                        <?php if ($item['availability'] === 'delayed' && !empty($item['delay'])): ?>
                          · Délai indiqué <?= h($item['delay']) ?>
                        <?php endif; ?>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                  <?php if ($actions !== []): ?>
                    <form class="admin-form admin-form--status" method="post" action="<?= h($currentUrl) ?>">
                      <input type="hidden" name="action" value="change-status">
                      <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
                      <input type="hidden" name="order" value="<?= h($order['reference']) ?>">
                      <input type="hidden" name="current_status" value="<?= h($order['status']) ?>">
                      <div class="admin-field">
                        <label for="status-<?= h($order['reference']) ?>">Changer le statut</label>
                        <select id="status-<?= h($order['reference']) ?>" name="status" required>
                          <option value="">Choisir une action</option>
                          <?php foreach ($actions as $value => $label): ?>
                            <option value="<?= h($value) ?>"><?= h($label) ?></option>
                          <?php endforeach; ?>
                        </select>
                      </div>
                      <div><button type="submit" class="admin-button">Enregistrer le statut</button></div>
                    </form>
                  <?php endif; ?>
                </div>
              </details>
            <?php endforeach; ?>
          </div>
          <?php if ($pageNumber > 1 || $hasNextPage): ?>
            <nav class="admin-pagination" aria-label="Pages des commandes">
              <?php if ($pageNumber > 1): ?>
                <a class="text-link" href="<?= h($adminUrl . '?page=' . ($pageNumber - 1) . '#admin-orders') ?>">Page précédente</a>
              <?php endif; ?>
              <?php if ($hasNextPage): ?>
                <a class="text-link" href="<?= h($adminUrl . '?page=' . ($pageNumber + 1) . '#admin-orders') ?>">Page suivante</a>
              <?php endif; ?>
            </nav>
          <?php endif; ?>
        </section>
    <?php endif; ?>
  </main>
</body>
</html>
