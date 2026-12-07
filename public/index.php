<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

// найпростіше читання .env (у лабораторній роботі № 5 буде замінено окремим класом)
$envFile = __DIR__ . '/../.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if ($line[0] === '#' || !str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
    }
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

header('Content-Type: application/json; charset=utf-8');

if ($path === '/health') {
    echo json_encode([
        'status' => 'ok',
        'version' => '0.1.0',
        'app'    => 'infoklas-app',
        'env'    => $_ENV['APP_ENV'] ?? 'unknown',
        'php'    => PHP_VERSION,
        'time'   => date(DATE_ATOM),
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Не знайдено'], JSON_UNESCAPED_UNICODE);
