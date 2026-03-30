<?php
require_once 'functions.php';
// Clear all session data
$_SESSION = [];

// If session uses cookies, expire the cookie using the same params
if (ini_get('session.use_cookies')) {
	$params = session_get_cookie_params();
	setcookie(session_name(), '', time() - 42000,
		$params['path'], $params['domain'], $params['secure'], $params['httponly']
	);
}

session_unset();
session_destroy();

header('Location: ' . BASE_URL . 'index.php');
exit;
