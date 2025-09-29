<?php

namespace Core;

class Router
{
	private array $routes = [
		'GET' => [],
		'POST' => [],
	];

	private string $basePath;

	public function __construct(string $basePath = '')
	{
		$this->basePath = rtrim($basePath, '/');
	}

	public function get(string $path, callable|array $handler): void
	{
		$this->routes['GET'][$this->normalize($path)] = $handler;
	}

	public function post(string $path, callable|array $handler): void
	{
		$this->routes['POST'][$this->normalize($path)] = $handler;
	}

	public function dispatch(string $method, string $uri): void
	{
		$path = parse_url($uri, PHP_URL_PATH) ?? '/';
		if ($this->basePath && str_starts_with($path, $this->basePath)) {
			$path = substr($path, strlen($this->basePath));
		}
		$path = $this->normalize($path ?: '/');

		$handler = $this->routes[$method][$path] ?? null;
		if (!$handler) {
			http_response_code(404);
			echo '404 Not Found';
			return;
		}

		if (is_array($handler)) {
			[$class, $methodName] = $handler;
			$instance = new $class();
			call_user_func([$instance, $methodName]);
			return;
		}

		call_user_func($handler);
	}

	private function normalize(string $path): string
	{
		if ($path === '') {
			return '/';
		}
		return '/' . ltrim($path, '/');
	}
}
