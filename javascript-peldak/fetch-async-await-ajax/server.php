<?php

/**
 * Kis próbaszerver a fetch()-es példákhoz, Laravel nélkül.
 *
 * Futtatás ebben a mappában: php -S 127.0.0.1:8000 server.php
 *
 * A Laravel viselkedését utánozza, amennyire a cikkhez kell: session-token (419),
 * validációs hiba JSON-ban (422) vagy átirányítással, ha a kérés nem kér JSON-t.
 */
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(20));

$utvonal = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$metodus = $_SERVER['REQUEST_METHOD'];

/** A Laravel Request::expectsJson() megfelelője. */
function jsontVar(): bool
{
    return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', '/json')
        || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
}

function json(mixed $adat, int $statusz = 200): void
{
    http_response_code($statusz);
    header('Content-Type: application/json');
    echo json_encode($adat, JSON_UNESCAPED_UNICODE);
}

/** HTML hibaoldal, mint egy keretrendszer alapértelmezett 404-es vagy 500-as oldala. */
function htmlHiba(int $statusz): void
{
    http_response_code($statusz);
    header('Content-Type: text/html; charset=utf-8');
    echo "<!DOCTYPE html><title>{$statusz}</title><h1>{$statusz}</h1>";
}

// A példaoldal: a {{ csrf_token() }} helyére a session tokene kerül, mint a Blade-ben.
if ($metodus === 'GET' && $utvonal === '/') {
    header('Content-Type: text/html; charset=utf-8');
    echo str_replace('{{ csrf_token() }}', htmlspecialchars($_SESSION['csrf']), file_get_contents(__DIR__.'/index.html'));

    return;
}

if ($metodus === 'GET' && $utvonal === '/api/termekek') {
    // Az oldal választójával 404-et vagy 500-at is kérhetsz (süti), ahogy a cikk a Playwrighttal szimulálta.
    $hiba = (int) ($_COOKIE['szimulalt_hiba'] ?? 0);
    if (in_array($hiba, [404, 500], true)) {
        htmlHiba($hiba);

        return;
    }

    json([['id' => 42, 'nev' => 'Kávésbögre'], ['id' => 43, 'nev' => 'Teáskanna']]);

    return;
}

if ($metodus === 'POST' && $utvonal === '/api/kosar') {
    json(['kapott' => json_decode(file_get_contents('php://input'), true), 'content_type' => $_SERVER['CONTENT_TYPE'] ?? null], 201);

    return;
}

if ($metodus === 'GET' && $utvonal === '/api/jelentes') {
    session_write_close();
    sleep(6); // lassabb, mint a példa 5 másodperces időkorlátja

    json(['jelentes' => 'kész']);

    return;
}

if ($metodus === 'GET' && $utvonal === '/kereses') {
    session_write_close();
    usleep(300_000);
    $q = mb_strtolower($_GET['q'] ?? '');
    $szavak = ['alma', 'almás pite', 'alkalmazás', 'banán', 'barack', 'körte'];

    json(['q' => $q, 'talalatok' => array_values(array_filter($szavak, fn (string $szo): bool => $q !== '' && str_starts_with($szo, $q)))]);

    return;
}

if ($metodus === 'POST' && $utvonal === '/hirlevel') {
    if (! hash_equals($_SESSION['csrf'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
        jsontVar() ? json(['message' => 'CSRF token mismatch.'], 419) : htmlHiba(419);

        return;
    }

    $email = json_decode(file_get_contents('php://input'), true)['email'] ?? '';
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $uzenet = $email === '' ? 'The email field is required.' : 'The email field must be a valid email address.';
        if (jsontVar()) {
            json(['message' => $uzenet, 'errors' => ['email' => [$uzenet]]], 422);
        } else {
            // Hagyományos űrlapként kezeli: vissza az előző oldalra, ahogy a Laravel.
            http_response_code(302);
            header('Location: '.($_SERVER['HTTP_REFERER'] ?? '/'));
        }

        return;
    }

    json(['uzenet' => 'Feliratkoztál.'], 201);

    return;
}

// Ragasztó: lejárt munkamenet szimulálása (új token, a nyitott oldalé érvénytelen lesz)
if ($metodus === 'POST' && $utvonal === '/munkamenet-lejarat') {
    $_SESSION['csrf'] = bin2hex(random_bytes(20));
    json(['ok' => true]);

    return;
}

htmlHiba(404);
