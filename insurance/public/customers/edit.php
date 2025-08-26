<?php

declare(strict_types=1);

require __DIR__ . '/../../src/auth.php';
require __DIR__ . '/../../src/db.php';

require_login();

$pdo = get_pdo();
$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
	header('Location: /customers/index.php');
	exit;
}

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
		$stmt = $pdo->prepare('UPDATE customers SET first_name=?, last_name=?, email=?, phone=?, address=? WHERE id=?');
		$stmt->execute([$first, $last, $email ?: null, $phone ?: null, $address ?: null, $id]);
		header('Location: /customers/index.php');
		exit;
	}
}

$stmt = $pdo->prepare('SELECT * FROM customers WHERE id = ?');
$stmt->execute([$id]);
$customer = $stmt->fetch();
if (!$customer) {
	header('Location: /customers/index.php');
	exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Edit Customer</title>
	<link rel="stylesheet" href="/styles.css" />
</head>
<body>
	<header>
		<h1>Edit Customer</h1>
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
				<input name="first_name" value="<?php echo htmlspecialchars($customer['first_name'], ENT_QUOTES, 'UTF-8'); ?>" required />
			</label>
			<label>Last Name
				<input name="last_name" value="<?php echo htmlspecialchars($customer['last_name'], ENT_QUOTES, 'UTF-8'); ?>" required />
			</label>
			<label>Email
				<input type="email" name="email" value="<?php echo htmlspecialchars($customer['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" />
			</label>
			<label>Phone
				<input name="phone" value="<?php echo htmlspecialchars($customer['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" />
			</label>
			<label>Address
				<input name="address" value="<?php echo htmlspecialchars($customer['address'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" />
			</label>
			<button type="submit">Save</button>
		</form>
	</main>
</body>
</html>