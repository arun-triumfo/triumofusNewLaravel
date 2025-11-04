<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\portfolio;

class PortfolioApiController extends Controller
{
	public function index(Request $request)
	{
		$limit = (int) $request->query('limit', 0);
		$random = (bool) $request->query('random', false);
		$query = portfolio::where('status', '1');
		if ($random) {
			$query->inRandomOrder();
		} else {
			$query->orderBy('sequence', 'ASC');
		}
		if ($limit > 0) {
			$query->limit($limit);
		}
		$items = $query->get()->map(function ($item) {
			$item->image_url = url("/api/images/portfolio/{$item->thumbnail}");
			return $item;
		});

		return response()->json([
			'success' => true,
			'data' => $items,
		]);
	}
}


