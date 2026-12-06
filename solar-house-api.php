<?php

declare(strict_types=1);

require __DIR__ . '/solar-house/backend.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex');

function solar_read_checkout_request(): array
{
    $origin = $_SERVER['HTTP_ORIGIN'] ?? null;
    $site = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? null;
    $scheme = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? '';
    $expectedOrigin = $scheme . '://' . $host;
    if (($site !== null && !in_array($site, ['same-origin', 'none'], true))
        || ($origin !== null && strcasecmp($origin, $expectedOrigin) !== 0)) {
        throw new SolarCheckoutError(403, 'Cette requête ne provient pas de la boutique.');
    }
    $type = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '', 2)[0]));
    if ($type !== 'application/json') {
        throw new SolarCheckoutError(415, 'La requête doit être au format JSON.');
    }
    $body = file_get_contents('php://input', false, null, 0, 8193);
    if ($body === false || strlen($body) > 8192) {
        throw new SolarCheckoutError(413, 'La requête est trop volumineuse.');
    }
    try {
        $payload = json_decode($body, true, 16, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        throw new SolarCheckoutError(400, 'La requête JSON est invalide.');
    }
    if (!is_array($payload) || array_is_list($payload)) {
        throw new SolarCheckoutError(400, 'La requête JSON est invalide.');
    }
    return $payload;
}

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? '';
    $action = $_GET['action'] ?? '';
    $catalogue = require __DIR__ . '/solar-house/catalogue.php';
    if ($method === 'GET' && $action === '') {
        $result = solar_catalog_state(solar_db(), $catalogue);
    } elseif ($method === 'POST' && in_array($action, ['preview', 'submit'], true)) {
        $payload = solar_read_checkout_request();
        $db = solar_db();
        if ($action === 'preview') {
            $picks = solar_checkout_picks($payload, $catalogue);
            $payment = solar_checkout_payment($payload);
            $city = solar_checkout_text($payload + ['city' => ''], 'city', 'Ville ou localité', 0, 100);
            $result = solar_quote($db, $catalogue, $picks, $payment, $city, solar_signing_key($db));
        } else {
            $result = solar_submit($db, $catalogue, $payload, $_SERVER['REMOTE_ADDR'] ?? 'unknown');
        }
    } else {
        header('Allow: GET, POST');
        throw new SolarCheckoutError(405, 'Cette action est indisponible.');
    }
    echo solar_json($result);
} catch (SolarCheckoutError $error) {
    http_response_code($error->status);
    echo solar_json(['error' => $error->getMessage()]);
} catch (Throwable $error) {
    error_log('Solar House checkout unavailable (' . $error::class . ').');
    http_response_code(503);
    echo solar_json(['error' => 'La validation des commandes est temporairement indisponible. Réessayez plus tard ou contactez l’équipe.']);
}
