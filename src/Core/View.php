<?php

namespace Core;

class View
{
	public static function render(string $template, array $data = []): void
	{
		extract($data, EXTR_SKIP);
		$viewPath = __DIR__ . '/../Views/' . $template . '.php';
		$layoutPath = __DIR__ . '/../Views/layout.php';
		ob_start();
		if (is_file($viewPath)) {
			require $viewPath;
		} else {
			echo 'View not found: ' . htmlspecialchars($template);
		}
		$content = ob_get_clean();
		require $layoutPath;
	}
}
