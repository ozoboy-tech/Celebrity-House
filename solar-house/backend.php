<?php

declare(strict_types=1);

final class SolarCheckoutError extends RuntimeException
{
    public function __construct(public readonly int $status, string $message)
    {
        parent::__construct($message);
    }
}

function solar_private_path(string $path): string
{
    $path = str_replace('\\', '/', $path);
    if (!preg_match('~^(?:[a-z]:)?/[^/].+$~iD', $path)) {
        throw new RuntimeException('SOLAR_DB_PATH doit être un chemin absolu local.');
    }
    $directory = realpath(dirname($path));
    $filename = basename($path);
    if ($directory === false || !is_dir($directory) || $filename === '.' || $filename === '..'
        || str_contains($filename, ':')) {
        throw new RuntimeException('Le répertoire privé de la boutique doit exister.');
    }

    $file = $directory . DIRECTORY_SEPARATOR . $filename;
    if (is_link($file) || (file_exists($file) && !is_file($file))) {
        throw new RuntimeException('Le fichier SQLite de la boutique est invalide.');
    }
    $candidate = str_replace('\\', '/', $directory);
    $roots = [dirname(__DIR__), $_SERVER['DOCUMENT_ROOT'] ?? ''];
    foreach ($roots as $root) {
        if ($root === '' || ($absolute = realpath($root)) === false) {
            continue;
        }
        $public = rtrim(str_replace('\\', '/', $absolute), '/');
        if (DIRECTORY_SEPARATOR === '\\') {
            $public = strtolower($public);
            $candidate = strtolower($candidate);
        }
        if ($candidate === $public || str_starts_with($candidate, $public . '/')) {
            throw new RuntimeException('Le fichier SQLite doit se trouver hors des dossiers publics.');
        }
    }
    return $file;
}

function solar_db(): PDO
{
    static $database = null;
    if ($database !== null) {
        return $database;
    }

    $path = getenv('SOLAR_DB_PATH');
    if (!is_string($path) || $path === '') {
        throw new RuntimeException('SOLAR_DB_PATH n’est pas configuré.');
    }
    $file = solar_private_path($path);
    $permissions = umask(0077);
    try {
        $pdo = new PDO('sqlite:' . $file, options: [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA busy_timeout = 5000');
        $pdo->exec(<<<'SQL'
            CREATE TABLE IF NOT EXISTS solar_products (
                id TEXT PRIMARY KEY,
                price INTEGER CHECK (price BETWEEN 0 AND 1000000000),
                reference TEXT,
                stock INTEGER CHECK (stock >= 0),
                delay TEXT
            );
            CREATE TABLE IF NOT EXISTS solar_orders (
                reference TEXT PRIMARY KEY,
                attempt_hash TEXT NOT NULL UNIQUE,
                request_hash TEXT NOT NULL,
                kind TEXT NOT NULL CHECK (kind IN ('order', 'request')),
                payment TEXT NOT NULL CHECK (payment IN ('delivery', 'direct')),
                status TEXT NOT NULL CHECK (status IN ('received', 'pending_payment', 'paid', 'fulfilled', 'cancelled')),
                created_at TEXT NOT NULL,
                items TEXT NOT NULL,
                customer TEXT NOT NULL,
                subtotal INTEGER,
                delivery INTEGER,
                total INTEGER,
                payment_instructions TEXT
            );
            CREATE INDEX IF NOT EXISTS solar_orders_created_at ON solar_orders (created_at);
            CREATE TABLE IF NOT EXISTS solar_metadata (
                name TEXT PRIMARY KEY,
                value TEXT NOT NULL
            );
            CREATE TABLE IF NOT EXISTS solar_rate_limits (
                scope TEXT PRIMARY KEY,
                window_started INTEGER NOT NULL,
                hits INTEGER NOT NULL
            );
            SQL);
    } finally {
        umask($permissions);
    }
    return $database = $pdo;
}

function solar_json(array $value): string
{
    return json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function solar_signing_key(PDO $db): string
{
    $get = $db->query("SELECT value FROM solar_metadata WHERE name = 'checkout_key'");
    $key = $get->fetchColumn();
    $get->closeCursor();
    if (is_string($key)) {
        return $key;
    }
    $insert = $db->prepare("INSERT OR IGNORE INTO solar_metadata (name, value) VALUES ('checkout_key', ?)");
    $insert->execute([bin2hex(random_bytes(32))]);
    return (string) $db->query("SELECT value FROM solar_metadata WHERE name = 'checkout_key'")->fetchColumn();
}

function solar_payment_instructions(): ?array
{
    $number = trim((string) getenv('SOLAR_PAYMENT_NUMBER'));
    if (!preg_match('/^\+?[0-9][0-9 .()-]{5,23}[0-9]$/D', $number)) {
        return null;
    }
    $digits = preg_replace('/[^0-9]/', '', $number);
    if (strlen($digits) < 7 || strlen($digits) > 15) {
        return null;
    }
    $provider = trim((string) getenv('SOLAR_PAYMENT_PROVIDER'));
    return ['number' => $number, 'provider' => $provider === '' ? null : $provider];
}

function solar_delivery_fee(): ?int
{
    $value = getenv('SOLAR_DELIVERY_FEE_FCFA');
    if ($value === false || !preg_match('/^(0|[1-9][0-9]{0,8})$/D', $value)) {
        return null;
    }
    return (int) $value;
}

function solar_normalize_city(string $city): string
{
    return trim(preg_replace('/[\p{Z}\t]+/u', ' ', $city) ?? '');
}

function solar_delivery_cities(): array
{
    return array_values(array_filter(array_map(
        'solar_normalize_city',
        explode(',', (string) getenv('SOLAR_DELIVERY_CITIES')),
    ), static fn (string $city): bool => $city !== ''));
}

function solar_delivery_city(string $city): ?string
{
    foreach (solar_delivery_cities() as $allowed) {
        if (preg_match('~^' . preg_quote($allowed, '~') . '$~iuD', $city) === 1) {
            return $allowed;
        }
    }
    return null;
}

function solar_stock_rows(PDO $db): array
{
    return $db->query('SELECT id, price, reference, stock, delay FROM solar_products')
        ->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
}

function solar_product_state(array $product, array $row, int $quantity = 1): array
{
    $reference = isset($row['reference']) ? trim($row['reference']) : '';
    $price = $product['quoteOnly'] || $reference === '' || $row['price'] === null ? null : (int) $row['price'];
    $stock = $row['stock'];
    return [
        'price' => $price,
        'reference' => $price === null ? null : $reference,
        'availability' => $stock === null ? 'pending' : ((int) $stock >= $quantity ? 'available' : 'delayed'),
        'delay' => $row['delay'],
    ];
}

function solar_catalog_state(PDO $db, array $catalogue): array
{
    $rows = solar_stock_rows($db);
    $products = [];
    foreach ($catalogue as $id => $product) {
        $products[$id] = solar_product_state(
            $product,
            $rows[$id] ?? ['price' => null, 'stock' => null, 'delay' => null],
        );
    }
    return [
        'products' => $products,
        'directPaymentAvailable' => solar_delivery_fee() !== null && solar_delivery_cities() !== []
            && solar_payment_instructions() !== null,
    ];
}

function solar_checkout_picks(array $payload, array $catalogue): array
{
    $items = $payload['items'] ?? null;
    if (!is_array($items) || !array_is_list($items) || $items === [] || count($items) > count($catalogue)) {
        throw new SolarCheckoutError(422, 'Ajoutez au moins un kit au panier.');
    }
    $picks = [];
    foreach ($items as $item) {
        $id = is_array($item) ? ($item['id'] ?? null) : null;
        $quantity = is_array($item) ? ($item['quantity'] ?? null) : null;
        if (!is_string($id) || !isset($catalogue[$id]) || isset($picks[$id])) {
            throw new SolarCheckoutError(422, 'Le panier contient une référence invalide ou en double.');
        }
        if (!is_int($quantity) || $quantity < 1 || $quantity > 99) {
            throw new SolarCheckoutError(422, 'Saisissez une quantité entière de 1 à 99 pour chaque kit.');
        }
        $picks[$id] = $quantity;
    }
    ksort($picks);
    return $picks;
}

function solar_checkout_payment(array $payload): string
{
    $payment = $payload['payment'] ?? 'delivery';
    if (!in_array($payment, ['delivery', 'direct'], true)) {
        throw new SolarCheckoutError(422, 'Choisissez un mode de paiement disponible.');
    }
    return $payment;
}

function solar_checkout_text(array $data, string $field, string $label, int $minimum, int $maximum): string
{
    $value = $data[$field] ?? null;
    $trimmed = is_string($value) ? trim($value) : '';
    if (!preg_match('/^[^\p{Cc}]{' . $minimum . ',' . $maximum . '}$/uD', $trimmed)) {
        throw new SolarCheckoutError(422, 'Vérifiez le champ « ' . $label . ' ».');
    }
    return $trimmed;
}

function solar_checkout_customer(array $payload): array
{
    $data = $payload['customer'] ?? null;
    if (!is_array($data)) {
        throw new SolarCheckoutError(422, 'Renseignez vos coordonnées de livraison.');
    }
    $name = solar_checkout_text($data, 'name', 'Nom', 2, 100);
    $phone = solar_checkout_text($data, 'phone', 'Téléphone', 7, 25);
    $digits = preg_replace('/[^0-9]/', '', $phone);
    if (!preg_match('/^\+?[0-9 ()\p{Zs}.-]+$/uD', $phone) || strlen($digits) < 7 || strlen($digits) > 15) {
        throw new SolarCheckoutError(422, 'Renseignez un numéro de téléphone valide.');
    }
    $city = solar_checkout_text($data, 'city', 'Ville ou localité', 2, 100);
    $address = solar_checkout_text($data, 'address', 'Adresse de livraison', 3, 250);
    $email = solar_checkout_text($data + ['email' => ''], 'email', 'E-mail', 0, 254);
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        throw new SolarCheckoutError(422, 'Renseignez une adresse e-mail valide.');
    }
    return [
        'name' => $name,
        'phone' => (str_starts_with($phone, '+') ? '+' : '') . $digits,
        'city' => $city,
        'address' => $address,
        'email' => $email === '' ? null : $email,
    ];
}

function solar_quote(PDO $db, array $catalogue, array $picks, string $payment, string $city, string $key): array
{
    $rows = solar_stock_rows($db);
    $items = [];
    $subtotal = 0;
    $reason = null;
    foreach ($picks as $id => $quantity) {
        $product = $catalogue[$id];
        $state = solar_product_state($product, $rows[$id] ?? ['price' => null, 'stock' => null, 'delay' => null], $quantity);
        $lineTotal = $state['price'] === null ? null : $state['price'] * $quantity;
        $subtotal = $lineTotal === null || $subtotal === null ? null : $subtotal + $lineTotal;
        $items[] = [
            'id' => $id,
            'name' => $product['name'],
            'reference' => $state['reference'],
            'quantity' => $quantity,
            'unitPrice' => $state['price'],
            'lineTotal' => $lineTotal,
            'availability' => $state['availability'],
            'delay' => $state['delay'],
        ];
        $reason ??= match (true) {
            $product['quoteOnly'] => 'L’équipe préparera un devis pour le kit agricole.',
            $state['availability'] !== 'available' => 'L’équipe doit confirmer la disponibilité et le délai.',
            $lineTotal === null => 'L’équipe doit confirmer la configuration et le prix exact.',
            default => null,
        };
    }

    $city = solar_normalize_city($city);
    $deliveryCity = solar_delivery_city($city);
    $delivery = $deliveryCity === null ? null : solar_delivery_fee();
    if ($delivery === null) {
        $reason ??= 'L’équipe doit confirmer les frais et modalités de livraison.';
    }
    $direct = $payment === 'direct' ? solar_payment_instructions() : null;
    if ($reason === null && $payment === 'direct' && $direct === null) {
        throw new SolarCheckoutError(422, 'Le paiement direct est indisponible. Choisissez le paiement à la livraison.');
    }
    $total = $reason === null ? $subtotal + $delivery : null;
    if ($total === 0 && $payment === 'direct') {
        throw new SolarCheckoutError(422, 'Choisissez le paiement à la livraison pour cette commande sans montant à régler.');
    }
    $result = [
        'kind' => $reason === null ? 'order' : 'request',
        'items' => $items,
        'subtotal' => $subtotal,
        'delivery' => $delivery,
        'total' => $total,
        'reason' => $reason,
    ];
    $result['revision'] = hash_hmac('sha256', solar_json([$payment, $direct, $deliveryCity ?? $city, $result]), $key);
    return $result;
}

function solar_limit_submission(PDO $db, string $key, string $client): void
{
    $now = time();
    $scope = hash_hmac('sha256', 'checkout:' . $client, $key);
    $cleanup = $db->prepare('DELETE FROM solar_rate_limits WHERE window_started < ?');
    $cleanup->execute([$now - 900]);
    $update = $db->prepare(
        'INSERT INTO solar_rate_limits (scope, window_started, hits) VALUES (?, ?, 1)
         ON CONFLICT (scope) DO UPDATE SET hits = hits + 1 WHERE hits < 30'
    );
    $update->execute([$scope, $now]);
    if ($update->rowCount() === 0) {
        throw new SolarCheckoutError(429, 'Trop de tentatives récentes. Réessayez dans quelques minutes.');
    }
}

function solar_receipt(array $record): array
{
    $instructions = $record['status'] === 'pending_payment' ? $record['payment_instructions'] : null;
    return [
        'kind' => $record['kind'],
        'reference' => $record['reference'],
        'date' => $record['created_at'],
        'items' => json_decode($record['items'], true, flags: JSON_THROW_ON_ERROR),
        'subtotal' => $record['subtotal'],
        'delivery' => $record['delivery'],
        'total' => $record['total'],
        'payment' => $record['kind'] === 'order' ? $record['payment'] : null,
        'paymentInstructions' => $instructions === null ? null : json_decode($instructions, true, flags: JSON_THROW_ON_ERROR),
    ];
}

function solar_submit(PDO $db, array $catalogue, array $payload, string $client): array
{
    $picks = solar_checkout_picks($payload, $catalogue);
    $payment = solar_checkout_payment($payload);
    $customer = solar_checkout_customer($payload);
    $revision = $payload['revision'] ?? null;
    $attempt = $payload['attempt'] ?? null;
    if (!is_string($revision) || !preg_match('/^[a-f0-9]{64}$/D', $revision)
        || !is_string($attempt) || !preg_match('/^[a-f0-9]{8}-[a-f0-9]{4}-4[a-f0-9]{3}-[89ab][a-f0-9]{3}-[a-f0-9]{12}$/iD', $attempt)) {
        throw new SolarCheckoutError(422, 'Vérifiez de nouveau le récapitulatif avant de valider.');
    }
    $key = solar_signing_key($db);
    $attemptHash = hash('sha256', strtolower($attempt));
    $requestHash = hash_hmac('sha256', solar_json([$picks, $payment, $customer, $revision]), $key);

    $db->exec('BEGIN IMMEDIATE');
    try {
        $lookup = $db->prepare('SELECT * FROM solar_orders WHERE attempt_hash = ?');
        $lookup->execute([$attemptHash]);
        $existing = $lookup->fetch();
        $lookup->closeCursor();
        if ($existing !== false) {
            if (!hash_equals($existing['request_hash'], $requestHash)) {
                throw new SolarCheckoutError(409, 'Cette validation a déjà été utilisée. Vérifiez de nouveau le panier.');
            }
            $result = solar_receipt($existing);
            $db->exec('COMMIT');
            return $result;
        }

        $quote = solar_quote($db, $catalogue, $picks, $payment, $customer['city'], $key);
        if (!hash_equals($quote['revision'], $revision)) {
            throw new SolarCheckoutError(409, 'Le panier a changé. Vérifiez le nouveau récapitulatif avant de le valider.');
        }
        solar_limit_submission($db, $key, $client);
        if ($quote['kind'] === 'order') {
            $reserve = $db->prepare('UPDATE solar_products SET stock = stock - ? WHERE id = ? AND stock >= ?');
            foreach ($picks as $id => $quantity) {
                $reserve->execute([$quantity, $id, $quantity]);
                if ($reserve->rowCount() !== 1) {
                    throw new SolarCheckoutError(409, 'La disponibilité a changé. Vérifiez de nouveau votre panier.');
                }
            }
        }
        $instructions = $quote['kind'] === 'order' && $payment === 'direct' ? solar_payment_instructions() : null;
        $record = [
            'reference' => 'SH-' . gmdate('Ymd') . '-' . strtoupper(bin2hex(random_bytes(10))),
            'attempt_hash' => $attemptHash,
            'request_hash' => $requestHash,
            'kind' => $quote['kind'],
            'payment' => $payment,
            'status' => $instructions === null ? 'received' : 'pending_payment',
            'created_at' => gmdate('c'),
            'items' => solar_json($quote['items']),
            'customer' => solar_json($customer),
            'subtotal' => $quote['subtotal'],
            'delivery' => $quote['delivery'],
            'total' => $quote['total'],
            'payment_instructions' => $instructions === null ? null : solar_json($instructions),
        ];
        $insert = $db->prepare(
            'INSERT INTO solar_orders (reference, attempt_hash, request_hash, kind, payment, status,
                created_at, items, customer, subtotal, delivery, total, payment_instructions)
             VALUES (:reference, :attempt_hash, :request_hash, :kind, :payment, :status,
                :created_at, :items, :customer, :subtotal, :delivery, :total, :payment_instructions)'
        );
        $insert->execute($record);
        $result = solar_receipt($record);
        $db->exec('COMMIT');
        return $result;
    } catch (Throwable $error) {
        $db->exec('ROLLBACK');
        throw $error;
    }
}
