<?php

namespace Controllers;

class LocaleController
{
	public function set(): void
	{
		$allowed = ['uz','ru','en'];
		$code = isset($_GET['lang']) ? strtolower((string)$_GET['lang']) : 'uz';
		if (!in_array($code, $allowed, true)) {
			$code = 'uz';
		}
		if (session_status() === \PHP_SESSION_NONE) {
			session_start();
		}
		$_SESSION['lang'] = $code;

		// Reload I18n with new language
		\Core\I18n::load($code);

		$ref = $_SERVER['HTTP_REFERER'] ?? '/';
		header('Location: ' . $ref);
		exit;
	}
}
