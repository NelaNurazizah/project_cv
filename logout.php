<?php
// logout.php - destroy session and redirect
require_once __DIR__ . '/config/helpers.php';
// clear session data and cookie
if (session_status() !== PHP_SESSION_NONE) {
	$_SESSION = [];
	if (ini_get('session.use_cookies')) {
		$params = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000,
			$params['path'], $params['domain'], $params['secure'], $params['httponly']
		);
	}
	session_unset();
	session_destroy();
}
redirect('/project_cv/login.php');
