<?php

declare(strict_types=1);

require __DIR__ . '/../../src/auth.php';
require __DIR__ . '/../../src/db.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$pdo = get_pdo();
	$id = (int) ($_POST['id'] ?? 0);
	if ($id > 0) {
		$stmt = $pdo->prepare('DELETE FROM customers WHERE id = ?');
		$stmt->execute([$id]);
	}
}

header('Location: /customers/index.php');
exit;