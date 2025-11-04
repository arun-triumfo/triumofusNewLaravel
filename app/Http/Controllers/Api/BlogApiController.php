<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\blog;

class BlogApiController extends Controller
{
    /**
     * Return paginated list of published blogs
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 9);
        $page = (int) $request->query('page', 1);

        // Basic caching to reduce DB hits
        $cacheKey = sprintf('api_blog_index_%d_%d', $page, $perPage);
        $result = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($perPage) {
            return blog::where('status', '1')
                ->orderBy('id', 'DESC')
                ->paginate($perPage);
        });

        return response()->json([
            'success' => true,
            'data' => $result->items(),
            'meta' => [
                'current_page' => $result->currentPage(),
                'per_page' => $result->perPage(),
                'total' => $result->total(),
                'last_page' => $result->lastPage(),
            ],
        ]);
    }

    /**
     * Return blog details by slug along with latest sidebar posts
     */
    public function show($slug)
    {
        $blog = blog::where([['url', $slug], ['status', '1']])->first();

        if (!$blog) {
            return response()->json([
                'success' => false,
                'message' => 'Blog not found',
            ], 404);
        }

        $sidebarLimit = (int) ($blog->latestblog ?? 5);
        $latest = blog::where('url', '!=', $slug)
            ->where('status', '1')
            ->orderBy('id', 'DESC')
            ->limit($sidebarLimit)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'blog' => $blog,
                'latest' => $latest,
            ],
        ]);
    }
}



