<?php

declare(strict_types=1);

$rootDir = dirname(__DIR__);
$envPath = $rootDir . DIRECTORY_SEPARATOR . '.env';

if (file_exists($envPath)) {
	$lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	foreach ($lines as $line) {
		if (str_starts_with(trim($line), '#')) {
			continue;
		}
		[$key, $value] = array_map('trim', explode('=', $line, 2));
		$_ENV[$key] = $value;
	}
}

function env(string $key, ?string $default = null): ?string {
	return $_ENV[$key] ?? getenv($key) ?: $default;
}

return [
	'db' => [
		'host' => env('DB_HOST', '127.0.0.1'),
		'port' => (int) env('DB_PORT', '3306'),
		'name' => env('DB_NAME', 'insurance_db'),
		'user' => env('DB_USER', 'insurance_user'),
		'pass' => env('DB_PASS', 'change_me'),
	],
	'app' => [
		'env' => env('APP_ENV', 'local'),
		'debug' => env('APP_DEBUG', 'true') === 'true',
	],
];