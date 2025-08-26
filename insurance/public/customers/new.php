<?php

declare(strict_types=1);

require __DIR__ . '/../../src/auth.php';
require __DIR__ . '/../../src/db.php';

require_login();

$pdo = get_pdo();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$first = trim($_POST['first_name'] ?? '');
	$last = trim($_POST['last_name'] ?? '');
	$email = trim($_POST['email'] ?? '');
	$phone = trim($_POST['phone'] ?? '');
	$address = trim($_POST['address'] ?? '');
	if ($first === '' || $last === '') {
		$error = 'First and Last name are required.';
	} else {
		$stmt = $pdo->prepare('INSERT INTO customers (first_name, last_name, email, phone, address) VALUES (?,?,?,?,?)');
		$stmt->execute([$first, $last, $email ?: null, $phone ?: null, $address ?: null]);
		header('Location: /customers/index.php');
		exit;
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>New Customer</title>
	<link rel="stylesheet" href="/styles.css" />
</head>
<body>
	<header>
		<h1>New Customer</h1>
		<nav>
			<a href="/customers/index.php">Back to Customers</a>
		</nav>
	</header>
	<main class="container">
		<?php if ($error): ?>
			<p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
		<?php endif; ?>
		<form method="post">
			<label>First Name
				<input name="first_name" required />
			</label>
			<label>Last Name
				<input name="last_name" required />
			</label>
			<label>Email
				<input type="email" name="email" />
			</label>
			<label>Phone
				<input name="phone" />
			</label>
			<label>Address
				<input name="address" />
			</label>
			<button type="submit">Create</button>
		</form>
	</main>
</body>
</html>