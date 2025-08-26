<?php

declare(strict_types=1);

function start_session_once(): void {
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
}

function is_logged_in(): bool {
	start_session_once();
	return isset($_SESSION['user_id']);
}

function require_login(): void {
	if (!is_logged_in()) {
		header('Location: /login.php');
		exit;
	}
}

function login_user(array $user): void {
	start_session_once();
	$_SESSION['user_id'] = (int) $user['id'];
	$_SESSION['user_name'] = (string) $user['name'];
}

function logout_user(): void {
	start_session_once();
	$_SESSION = [];
	if (ini_get('session.use_cookies')) {
		$params = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
	}
	session_destroy();
}