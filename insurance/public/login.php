<?php

declare(strict_types=1);

require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/db.php';

start_session_once();

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$email = trim($_POST['email'] ?? '');
	$password = (string) ($_POST['password'] ?? '');
	if ($email === '' || $password === '') {
		$error = 'Email and password are required.';
	} else {
		$pdo = get_pdo();
		$stmt = $pdo->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ? LIMIT 1');
		$stmt->execute([$email]);
		$user = $stmt->fetch();
		if ($user && password_verify($password, $user['password_hash'])) {
			login_user($user);
			header('Location: /index.php');
			exit;
		}
		$error = 'Invalid credentials.';
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Login</title>
	<link rel="stylesheet" href="/styles.css" />
</head>
<body>
	<main class="auth">
		<h1>Login</h1>
		<?php if ($error): ?>
			<p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
		<?php endif; ?>
		<form method="post" action="/login.php">
			<label>Email
				<input type="email" name="email" required />
			</label>
			<label>Password
				<input type="password" name="password" required />
			</label>
			<button type="submit">Login</button>
		</form>
	</main>
</body>
</html>