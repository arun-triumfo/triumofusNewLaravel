<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AnyCors
{
	public function handle(Request $request, Closure $next)
	{
		$headers = [
			'Access-Control-Allow-Origin' => '*',
			'Access-Control-Allow-Methods' => 'GET, POST, PUT, PATCH, DELETE, OPTIONS',
			'Access-Control-Allow-Headers' => 'Content-Type, Authorization, X-Requested-With',
		];

		if ($request->getMethod() === 'OPTIONS') {
			return response('', 204)->withHeaders($headers);
		}

		$response = $next($request);
		foreach ($headers as $k => $v) {
			$response->headers->set($k, $v, true);
		}
		return $response;
	}
}
