<?php

declare(strict_types=1);

require __DIR__ . '/../../src/auth.php';
require __DIR__ . '/../../src/db.php';

require_login();

$pdo = get_pdo();
$customers = $pdo->query('SELECT id, first_name, last_name, email, phone FROM customers ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Customers</title>
	<link rel="stylesheet" href="/styles.css" />
</head>
<body>
	<header>
		<h1>Customers</h1>
		<nav>
			<a href="/index.php">Dashboard</a>
			<a href="/customers/new.php">New Customer</a>
		</nav>
	</header>
	<main class="container">
		<table class="table">
			<thead>
				<tr>
					<th>ID</th>
					<th>Name</th>
					<th>Email</th>
					<th>Phone</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($customers as $c): ?>
					<tr>
						<td><?php echo (int) $c['id']; ?></td>
						<td><?php echo htmlspecialchars($c['first_name'] . ' ' . $c['last_name'], ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($c['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
						<td><?php echo htmlspecialchars($c['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
						<td class="actions">
							<a href="/customers/edit.php?id=<?php echo (int) $c['id']; ?>">Edit</a>
							<form method="post" action="/customers/delete.php" style="display:inline" onsubmit="return confirm('Delete this customer?');">
								<input type="hidden" name="id" value="<?php echo (int) $c['id']; ?>" />
								<button type="submit">Delete</button>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</main>
</body>
</html>