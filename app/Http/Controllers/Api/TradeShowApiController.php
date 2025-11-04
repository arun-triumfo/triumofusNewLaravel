<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\tradeshow;
use App\Models\table_city;
use App\Models\table_country;
use Carbon\Carbon;

class TradeShowApiController extends Controller
{
    /**
     * Get upcoming trade shows with pagination and sorting
     */
    public function getUpcomingTradeShows(Request $request)
    {
        try {
            // Get query parameters
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 12);
            $sortBy = $request->get('sortby', 'start_date');
            $sortOrder = $request->get('sortorder', 'asc');
            $search = $request->get('search', null);
            
            // Validate sort parameters
            $allowedSortFields = ['start_date', 'end_date', 'event_name', 'created_at'];
            $allowedSortOrders = ['asc', 'desc'];
            
            if (!in_array($sortBy, $allowedSortFields)) {
                $sortBy = 'start_date';
            }
            
            if (!in_array($sortOrder, $allowedSortOrders)) {
                $sortOrder = 'asc';
            }
            
            // Get current date for upcoming shows
            $currentDate = Carbon::now()->format('Y-m-d');
            
            // Query upcoming trade shows
            $query = tradeshow::where('status', 1)
                ->where('start_date', '>=', $currentDate)
                ->with(['city:id,name', 'country:id,name']);

            // Apply search filter if provided
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('event_name', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%")
                      ->orWhere('tradshow_title', 'like', "%{$search}%");
                })
                ->orWhereHas('city', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('country', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            }

            $query->orderBy($sortBy, $sortOrder);
            
            // Get total count for pagination
            $total = $query->count();
            
            // Get paginated results
            $tradeShows = $query->skip(($page - 1) * $limit)
                ->take($limit)
                ->get()
                ->map(function ($tradeShow) {
                    return [
                        'id' => $tradeShow->id,
                        'event_name' => $tradeShow->event_name,
                        'slug' => $tradeShow->slug,
                        'event_logo' => $tradeShow->event_logo,
                        'alt_tag' => $tradeShow->alt_tag,
                        'fair_category' => $tradeShow->fair_category,
                        'start_date' => $tradeShow->start_date,
                        'end_date' => $tradeShow->end_date,
                        'city' => $tradeShow->city ? $tradeShow->city->name : null,
                        'country' => $tradeShow->country ? $tradeShow->country->name : null,
                        'tradshow_title' => $tradeShow->tradshow_title,
                        'description' => $tradeShow->description,
                        'bottom_title' => $tradeShow->bottom_title,
                        'bottom_desc' => $tradeShow->bottom_desc,
                        'meta_title' => $tradeShow->meta_title,
                        'meta_desc' => $tradeShow->meta_desc,
                        'status' => $tradeShow->status,
                        'created_at' => $tradeShow->created_at,
                        'updated_at' => $tradeShow->updated_at
                    ];
                });
            
            return response()->json([
                'success' => true,
                'data' => $tradeShows,
                'pagination' => [
                    'current_page' => (int)$page,
                    'per_page' => (int)$limit,
                    'total' => $total,
                    'last_page' => ceil($total / $limit),
                    'from' => (($page - 1) * $limit) + 1,
                    'to' => min($page * $limit, $total)
                ],
                'sorting' => [
                    'sort_by' => $sortBy,
                    'sort_order' => $sortOrder
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching trade shows: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get trade show by slug
     */
    public function getTradeShowBySlug($slug)
    {
        try {
            $tradeShow = tradeshow::where('slug', $slug)
                ->where('status', 1)
                ->with(['city:id,name', 'country:id,name'])
                ->first();
            
            if (!$tradeShow) {
                return response()->json([
                    'success' => false,
                    'message' => 'Trade show not found'
                ], 404);
            }
            
            // Get related trade shows (excluding current one, limit to 5)
            $relatedShows = tradeshow::where('status', 1)
                ->where('id', '!=', $tradeShow->id)
                ->where('fair_category', $tradeShow->fair_category)
                ->with(['city:id,name', 'country:id,name'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($relatedShow) {
                    return [
                        'id' => $relatedShow->id,
                        'event_name' => $relatedShow->event_name,
                        'slug' => $relatedShow->slug,
                        'event_logo' => $relatedShow->event_logo,
                        'alt_tag' => $relatedShow->alt_tag,
                        'tradshow_title' => $relatedShow->tradshow_title,
                        'city' => $relatedShow->city ? $relatedShow->city->name : null,
                        'country' => $relatedShow->country ? $relatedShow->country->name : null,
                        'start_date' => $relatedShow->start_date,
                        'end_date' => $relatedShow->end_date,
                        'created_at' => $relatedShow->created_at
                    ];
                });

            $data = [
                'id' => $tradeShow->id,
                'event_name' => $tradeShow->event_name,
                'slug' => $tradeShow->slug,
                'event_logo' => $tradeShow->event_logo,
                'alt_tag' => $tradeShow->alt_tag,
                'fair_category' => $tradeShow->fair_category,
                'start_date' => $tradeShow->start_date,
                'end_date' => $tradeShow->end_date,
                                        'city' => $tradeShow->city ? $tradeShow->city->name : null,
                        'country' => $tradeShow->country ? $tradeShow->country->name : null,
                'tradshow_title' => $tradeShow->tradshow_title,
                'description' => $tradeShow->description,
                'bottom_title' => $tradeShow->bottom_title,
                'bottom_desc' => $tradeShow->bottom_desc,
                'meta_title' => $tradeShow->meta_title,
                'meta_desc' => $tradeShow->meta_desc,
                'status' => $tradeShow->status,
                'created_at' => $tradeShow->created_at,
                'updated_at' => $tradeShow->updated_at
            ];
            
            return response()->json([
                'success' => true,
                'data' => $data,
                'related_shows' => $relatedShows
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching trade show: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get all trade shows (for admin purposes)
     */
    public function getAllTradeShows(Request $request)
    {
        try {
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 20);
            $status = $request->get('status', null);
            
            $query = tradeshow::with(['city:id,name', 'country:id,name']);
            
            if ($status !== null) {
                $query->where('status', $status);
            }
            
            $total = $query->count();
            
            $tradeShows = $query->orderBy('created_at', 'desc')
                ->skip(($page - 1) * $limit)
                ->take($limit)
                ->get()
                ->map(function ($tradeShow) {
                    return [
                        'id' => $tradeShow->id,
                        'event_name' => $tradeShow->event_name,
                        'slug' => $tradeShow->slug,
                        'start_date' => $tradeShow->start_date,
                        'end_date' => $tradeShow->end_date,
                        'city' => $tradeShow->city ? $tradeShow->city->name : null,
                        'country' => $tradeShow->country ? $tradeShow->country->name : null,
                        'status' => $tradeShow->status,
                        'created_at' => $tradeShow->created_at
                    ];
                });
            
            return response()->json([
                'success' => true,
                'data' => $tradeShows,
                'pagination' => [
                    'current_page' => (int)$page,
                    'per_page' => (int)$limit,
                    'total' => $total,
                    'last_page' => ceil($total / $limit)
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching trade shows: ' . $e->getMessage()
            ], 500);
        }
    }
}