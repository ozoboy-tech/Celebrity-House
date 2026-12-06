<?php

declare(strict_types=1);

require __DIR__ . '/solar-house/backend.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex');

function solar_contact_payload(): array
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        throw new SolarCheckoutError(405, 'Cette action est indisponible.');
    }
    $scheme = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $origin = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? '');
    if (strcasecmp($_SERVER['HTTP_ORIGIN'] ?? '', $origin) !== 0
        || !in_array($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin', ['same-origin', 'none'], true)) {
        throw new SolarCheckoutError(403, 'Ouvrez le formulaire depuis le site Solar House.');
    }
    if (strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '', 2)[0])) !== 'application/json') {
        throw new SolarCheckoutError(415, 'Le format du message est invalide.');
    }
    $body = file_get_contents('php://input', false, null, 0, 8193);
    if ($body === false || strlen($body) > 8192) {
        throw new SolarCheckoutError(413, 'Le message est trop volumineux.');
    }
    $payload = json_decode($body, true, 8);
    if (!is_array($payload) || array_is_list($payload) || ($payload['company_url'] ?? '') !== '') {
        throw new SolarCheckoutError(422, 'Vérifiez les informations du formulaire.');
    }
    return $payload;
}

function solar_contact_validate(array $payload, array $projects): array
{
    $fields = [];
    foreach (['project', 'event_date', 'event_location', 'event_guests', 'message', 'name', 'phone'] as $field) {
        $value = $payload[$field] ?? '';
        $fields[$field] = is_string($value) ? trim($value) : '';
    }
    $errors = [];
    if (!isset($projects[$fields['project']])) {
        $errors[] = 'project';
    }
    if ($fields['project'] === 'evenement') {
        $date = $fields['event_date'];
        if ($date !== '' && (!preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $date, $parts)
            || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]))) {
            $errors[] = 'event_date';
        }
        if (!preg_match('/^[^\p{Cc}]{0,120}$/uD', $fields['event_location'])) {
            $errors[] = 'event_location';
        }
        if ($fields['event_guests'] !== '' && !preg_match('/^[1-9][0-9]{0,14}$/D', $fields['event_guests'])) {
            $errors[] = 'event_guests';
        }
    } else {
        $fields['event_date'] = $fields['event_location'] = $fields['event_guests'] = '';
    }
    $message = $fields['message'];
    if ($message === '' || mb_strlen($message, 'UTF-8') > 1200
        || preg_match('/\p{Cc}/u', str_replace(["\n", "\r", "\t"], '', $message))) {
        $errors[] = 'message';
    }
    if (!preg_match("/^[\\p{L}\\p{M}\\p{Zs}\\p{Pd}.'’·]{1,100}$/uD", $fields['name'])
        || preg_match_all('/\p{L}/u', $fields['name']) < 2) {
        $errors[] = 'name';
    }
    $phone = $fields['phone'];
    if ($phone !== '') {
        $digits = preg_replace('/[^0-9]/', '', $phone);
        $international = str_starts_with($phone, '+');
        $number = !$international && str_starts_with($digits, '00') ? substr($digits, 2) : $digits;
        if (!preg_match('/^\+?[0-9\p{Zs}().-]{1,32}$/uD', $phone) || !preg_match('/^[0-9]{8,15}$/D', $number)
            || ($international && str_starts_with($number, '0'))) {
            $errors[] = 'phone';
        }
    }
    return [$fields, $errors];
}

function solar_contact_limit(PDO $db): void
{
    $now = time();
    $client = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $scope = hash_hmac('sha256', 'contact:' . $client, solar_signing_key($db));
    $cutoff = $now - 900;
    $cleanup = $db->prepare('DELETE FROM solar_rate_limits WHERE window_started < ?');
    $cleanup->execute([$cutoff]);
    $update = $db->prepare(
        'INSERT INTO solar_rate_limits (scope, window_started, hits) VALUES (?, ?, 1)
         ON CONFLICT (scope) DO UPDATE SET hits = hits + 1 WHERE hits < 5'
    );
    $update->execute([$scope, $now]);
    if ($update->rowCount() === 0) {
        throw new SolarCheckoutError(429, 'Trop de tentatives récentes. Réessayez dans quelques minutes.');
    }
}

try {
    $payload = solar_contact_payload();
    $site = require __DIR__ . '/content/site.php';
    $projects = require __DIR__ . '/solar-house/contact-fields.php';
    [$fields, $errors] = solar_contact_validate($payload, $projects);
    if ($errors !== []) {
        http_response_code(422);
        echo solar_json(['fields' => array_intersect_key($site['contact']['errors'], array_flip($errors))]);
        exit;
    }

    $from = getenv('SOLAR_CONTACT_FROM');
    if (!is_string($from) || !filter_var($from, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('Adresse d’expédition absente ou invalide.');
    }
    solar_contact_limit(solar_db());

    $fields['project'] = $projects[$fields['project']];
    $body = [];
    foreach ($fields as $field => $value) {
        if ($value !== '') {
            $body[] = $site['contact']['prefill'][$field] . ' : ' . $value;
        }
    }
    $message = quoted_printable_encode(preg_replace('/\R/u', "\r\n", implode("\n", $body)));
    if (PHP_OS_FAMILY === 'Windows' && !ini_get('sendmail_path')) {
        $message = str_replace("\n.", "\n..", $message);
    }
    if (!@mail($site['email'], 'Solar House - Demande de contact', $message, [
        'From' => $from,
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Content-Transfer-Encoding' => 'quoted-printable',
    ])) {
        throw new RuntimeException('Le transport de messagerie a refusé le message.');
    }
    echo solar_json(['sent' => true]);
} catch (SolarCheckoutError $error) {
    http_response_code($error->status);
    echo solar_json(['error' => $error->getMessage()]);
} catch (Throwable $error) {
    error_log('Solar House contact unavailable (' . $error::class . ').');
    http_response_code(503);
    echo solar_json(['error' => 'L’envoi est indisponible pour le moment. Vous pouvez nous joindre avec les coordonnées de cette page.']);
}
