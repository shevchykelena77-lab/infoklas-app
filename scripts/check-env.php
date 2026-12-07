<?php
declare(strict_types=1);

$checks = [
    'PHP >= 8.2'        => version_compare(PHP_VERSION, '8.2.0', '>='),
    'Розширення pdo_mysql' => extension_loaded('pdo_mysql'),
    'Розширення mbstring'  => extension_loaded('mbstring'),
    'Розширення curl'      => extension_loaded('curl'),
    'Файл .env існує'      => is_file(__DIR__ . '/../.env'),
    'vendor/autoload.php'  => is_file(__DIR__ . '/../vendor/autoload.php'),
    'storage/logs доступний для запису' => is_writable(__DIR__ . '/../storage/logs'),
];

$failed = 0;
foreach ($checks as $name => $ok) {
    echo ($ok ? '[ OK ] ' : '[FAIL] ') . $name . PHP_EOL;
    if (!$ok) $failed++;
}
exit($failed === 0 ? 0 : 1);
