<?php

declare(strict_types=1);

$config = require __DIR__ . '/../src/config.php';

try {
	$serverDsn = sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $config['db']['host'], $config['db']['port']);
	$pdo = new PDO($serverDsn, $config['db']['user'], $config['db']['pass'], [
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
	]);
	$pdo->exec('CREATE DATABASE IF NOT EXISTS `' . $config['db']['name'] . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
	echo "Database ensured\n";
	$pdo->exec('USE `' . $config['db']['name'] . '`');
	$schemaSql = file_get_contents(__DIR__ . '/../db/schema.sql');
	$pdo->exec($schemaSql);
	echo "Schema applied\n";
	$seedSql = file_get_contents(__DIR__ . '/../db/seed.sql');
	$pdo->exec($seedSql);
	echo "Seed data applied\n";
	echo "Setup complete.\n";
	exit(0);
} catch (Throwable $e) {
	fwrite(STDERR, 'Setup error: ' . $e->getMessage() . "\n");
	exit(1);
}