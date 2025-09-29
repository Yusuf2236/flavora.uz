<?php

namespace Controllers;

use Core\View;

class ErrorController
{
	public function notFound(): void
	{
		http_response_code(404);
		
		$data = [
			'title' => '404 - Sahifa topilmadi',
			'bodyClass' => 'error-page',
			'content' => View::render('errors/404', [])
		];
		
		echo View::render('layout', $data);
	}
	
	public function serverError(): void
	{
		http_response_code(500);
		
		$data = [
			'title' => '500 - Server xatosi',
			'bodyClass' => 'error-page',
			'content' => View::render('errors/500', [])
		];
		
		echo View::render('layout', $data);
	}
	
	public function forbidden(): void
	{
		http_response_code(403);
		
		$data = [
			'title' => '403 - Ruxsat yo\'q',
			'bodyClass' => 'error-page',
			'content' => View::render('errors/403', [])
		];
		
		echo View::render('layout', $data);
	}
}
