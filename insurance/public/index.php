<?php

declare(strict_types=1);

require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/db.php';

start_session_once();

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Insurance Management System</title>
	<link rel="stylesheet" href="/styles.css" />
</head>
<body>
	<header>
		<h1>Insurance Management System</h1>
		<nav>
			<a href="/index.php">Dashboard</a>
			<a href="/customers/index.php">Customers</a>
			<a href="/policies/index.php">Policies</a>
			<a href="/claims/index.php">Claims</a>
			<a href="/payments/index.php">Payments</a>
			<?php if (is_logged_in()): ?>
				<span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User', ENT_QUOTES, 'UTF-8'); ?></span>
				<a href="/logout.php">Logout</a>
			<?php else: ?>
				<a href="/login.php">Login</a>
			<?php endif; ?>
		</nav>
	</header>
	<main>
		<section>
			<h2>Dashboard</h2>
			<p>Use the navigation to manage customers, policies, claims, and payments.</p>
		</section>
	</main>
</body>
</html>