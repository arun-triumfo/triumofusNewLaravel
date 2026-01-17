<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\navigation;
use App\Models\rentalexhibition;
use App\Models\majorcitymodel;
use App\Models\table_city;
use App\Models\cityfaq;

class RentalApiController extends Controller
{
	/**
	 * Get booth size page data for API consumption
	 * 
	 * @param Request $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getBoothSizePageData(Request $request)
	{
		try {
			// Get booth size from request parameters or URL
			$boothSize = $request->get('booth_size');
			$subUrl = $request->get('sub_url');
			
			// If not provided in request, try to extract from URL path
			if (!$boothSize) {
				$path = $request->path();
				$pathParts = explode('/', $path);
				
				if (count($pathParts) >= 2) {
					$subUrl = $pathParts[1];
					// Extract booth size from URL like "10x10-trade-show-booth"
					$boothSizeParts = explode('-', $subUrl);
					$boothSize = $boothSizeParts[0]; // This will get "10x10" from "10x10-trade-show-booth"
				}
			}
			
			if (!$boothSize) {
				return response()->json([
					'success' => false,
					'message' => 'Booth size parameter is required'
				], 400);
			}
			
			// Get rental data - sorted by click_count (descending), then by skucode
			$rentalData = DB::table('rentalexhibitions')
				->select(
					'rentalexhibitions.skucode',
					'rentalexhibitions.navid',
					'rentalexhibitions.boothsize',
					'rentalexhibitions.url',
					'rentalexhibitions.thumbnail',
					'rentalexhibitions.alttag',
					'rentalexhibitions.click_count',
					'navigations.p_slug',
					'navigations.id as mainnavid'
				)
				->leftJoin('navigations', 'navigations.id', '=', 'rentalexhibitions.navid')
				->where([
					['rentalexhibitions.boothsize', $boothSize],
					['rentalexhibitions.status', '1']
				])
				->orderBy('rentalexhibitions.click_count', 'DESC')
				->orderBy('rentalexhibitions.skucode', 'DESC')
				->get();
			
			// Get page data
			$pageData = navigation::where('p_slug', $subUrl)->get();
			
			// Determine selected rental by SKU when subUrl is a product code; fall back to first item
			$selectedRental = null;
			if (!empty($subUrl)) {
				$selectedRental = DB::table('rentalexhibitions')
					->select('id','skucode','boothsize','url','thumbnail','alttag','navid')
					->where('status', '1')
					->where('boothsize', $boothSize)
					->whereRaw('LOWER(skucode) = ?', [strtolower($subUrl)])
					->first();
			}
			$selectedRentalId = null;
			if ($selectedRental) {
				$selectedRentalId = $selectedRental->id;
			} elseif ($rentalData->isNotEmpty()) {
				$firstSku = $rentalData[0]->skucode ?? null;
				if ($firstSku) {
					$firstRental = DB::table('rentalexhibitions')
						->select('id')
						->where('status', '1')
						->where('boothsize', $boothSize)
						->whereRaw('LOWER(skucode) = ?', [strtolower($firstSku)])
						->first();
					$selectedRentalId = $firstRental->id ?? null;
				}
			}
			
			$imagedata = collect();
			if ($selectedRentalId) {
				$imagedata = DB::table('rentalimages')
					->select('id', 'rentalimg', 'created_at', 'updated_at')
					->where('rentalid', $selectedRentalId)
					->orderBy('id', 'ASC')
					->get();
			}
			
			return response()->json([
				'success' => true,
				'data' => [
					'rental_data' => $rentalData,
					'page_data' => $pageData,
					'booth_size' => $boothSize,
					'sub_url' => $subUrl,
					'imagedata' => $imagedata,
				]
			]);
			
		} catch (\Exception $e) {
			return response()->json([
				'success' => false,
				'message' => 'An error occurred while fetching booth size data',
				'error' => $e->getMessage()
			], 500);
		}
	}
	
	/**
	 * Get booth size page data by URL path (alternative method)
	 * 
	 * @param string $boothSize
	 * @param string $subUrl
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getBoothSizePageByPath($boothSize, $subUrl = null)
	{
		try {
			// Extract booth size from URL if it contains the full path
			// Handle URLs like "10x10-trade-show-booth" where we need to extract "10x10"
			if (strpos($boothSize, '-') !== false) {
				$boothSizeParts = explode('-', $boothSize);
				$boothSize = $boothSizeParts[0]; // Get "10x10" from "10x10-trade-show-booth"
			}
			
			// Get rental data
			$rentalData = DB::table('rentalexhibitions')
				->select(
					'rentalexhibitions.skucode',
					'rentalexhibitions.navid',
					'rentalexhibitions.id',
					'rentalexhibitions.boothsize',
					'rentalexhibitions.url',
					'rentalexhibitions.thumbnail',
					'rentalexhibitions.alttag',
					'navigations.p_slug',
					'navigations.id as mainnavid'
				)
				->leftJoin('navigations', 'navigations.id', '=', 'rentalexhibitions.navid')
				->where([
					['rentalexhibitions.boothsize', $boothSize],
					['rentalexhibitions.status', '1']
				])
				->orderBy('rentalexhibitions.skucode', 'DESC')
				->get();
			  
			
			// Get page data
			$pageData = navigation::where('p_slug', $subUrl)->get(); 
			
			// Determine selected rental by SKU when subUrl is a product code; fall back to first item
			$selectedRental = null;
			if (!empty($subUrl)) {
				$selectedRental = DB::table('rentalexhibitions')
					->select('id','skucode','boothsize','url','thumbnail','alttag','navid')
					->where('status', '1')
					->where('boothsize', $boothSize)
					->whereRaw('LOWER(skucode) = ?', [strtolower($subUrl)])
					->first();
			}
			$selectedRentalId = null;
			if ($selectedRental) {
				$selectedRentalId = $selectedRental->id;
			} elseif ($rentalData->isNotEmpty()) {
				$selectedRentalId = $rentalData[0]->id ?? null;
			}
			
			$imagedata = collect();
			if ($selectedRentalId) {
				$imagedata = DB::table('rentalimages')
					->select('id', 'rentalimg', 'created_at', 'updated_at')
					->where('rentalid', $selectedRentalId)
					->orderBy('id', 'ASC')
					->get();
			}
		
			return response()->json([
				'success' => true,
				'data' => [
					'rental_data' => $rentalData,
					'page_data' => $pageData,
					'booth_size' => $boothSize,
					'sub_url' => $subUrl,
					'imagedata' => $imagedata
				]
			]);
			
		} catch (\Exception $e) {
			return response()->json([
				'success' => false,
				'message' => 'An error occurred while fetching booth size data',
				'error' => $e->getMessage()
			], 500);
		}
	}

	/**
	 * Get booth size page data by full URL (handles URLs like "10x10-trade-show-booth")
	 * 
	 * @param string $boothSizeUrl
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getBoothSizePageByUrl($boothSizeUrl)
	{ 
		$pageData = navigation::where('p_slug', $boothSizeUrl)->count();
		if($pageData > 0){
		try {
			// Extract booth size from URL like "10x10-trade-show-booth"
			$boothSizeParts = explode('-', $boothSizeUrl);
			$boothSize = $boothSizeParts[0]; // This will get "10x10" from "10x10-trade-show-booth"
			
			// Get rental data - sorted by click_count (descending), then by skucode
			$rentalData = DB::table('rentalexhibitions')
				->select(
					'rentalexhibitions.id',
					'rentalexhibitions.skucode',
					'rentalexhibitions.navid',
					'rentalexhibitions.boothsize',
					'rentalexhibitions.url',
					'rentalexhibitions.thumbnail',
					'rentalexhibitions.alttag',
					'rentalexhibitions.click_count',
					'navigations.p_slug',
					'navigations.id as mainnavid',
					'metatitle',
					'metadesc'
				)
				->leftJoin('navigations', 'navigations.id', '=', 'rentalexhibitions.navid')
				->where([
					['rentalexhibitions.boothsize', $boothSize],
					['rentalexhibitions.status', '1']
				])
				->orderBy('rentalexhibitions.click_count', 'DESC')
				->orderBy('rentalexhibitions.skucode', 'DESC')
				->get();
			
			// Get page data using the full URL
			$pageData = navigation::where('p_slug', $boothSizeUrl)->get();
			
			// Get all images for each rental product
			$rentalDataWithImages = $rentalData->map(function ($rental) {
				$images = DB::table('rentalimages')
					->select('id', 'rentalimg', 'created_at', 'updated_at')
					->where('rentalid', $rental->id)
					->orderBy('id', 'ASC')
					->get();
				
				// Add images to the rental data
				$rental->images = $images;
				return $rental;
			});
			
			return response()->json([
				'success' => true,
				'type' => 'menu',
				'data' => [
					'rental_data' => $rentalDataWithImages,
					'page_data' => $pageData,
					'booth_size' => $boothSize,
					'sub_url' => $boothSizeUrl,
					'extracted_booth_size' => $boothSize,
					'meta_title'=>$pageData[0]->meta_title,    
					'meta_description'=>$pageData[0]->meta_description
				]
			]);
			
		} catch (\Exception $e) {
			return response()->json([
				'success' => false,
				'message' => 'An error occurred while fetching booth size data',
				'error' => $e->getMessage()
			], 500);
		}
		}
		else { 
			try { 
				// Check for exhibition stand URLs (Europe countries)
				$exhibitionStandData = $this->getExhibitionStandData($boothSizeUrl);
				if ($exhibitionStandData) {
					return response()->json([
						'success' => true,
						'type' => 'Europe',
						'data' => $exhibitionStandData
					]);
				}
				
				// Check for Las Vegas URL
				if ($boothSizeUrl === 'trade-show-booth-rental-and-exhibits-las-vegas') { 
					$datatradeshow = DB::table('tradeshows')
					->select('tradeshows.*', 'table_country.name as country', 'table_city.name as city','fair_category.category_name')
					->leftJoin('table_country' , 'tradeshows.country_id','=','table_country.id')
					->leftJoin('table_city' , 'tradeshows.city_id', '=', 'table_city.id')
					->leftJoin('fair_category' , 'tradeshows.fair_category', '=', 'fair_category.id')
					->where([['tradeshows.status', '1']])
					->orderby('id', 'DESC')
					->limit('9')
					->get();

					return response()->json([
						'success' => true,
						'type' => 'America',
						'data' => [
							'id' => 0,
							'name' => 'Las Vegas',
							'display_name' => 'Las Vegas',
							'url' => $boothSizeUrl,
							'type' => 'America',
							'toptitle' => 'Trade Show Booth Rental and Exhibits in Las Vegas',
							'topdesc' => 'Professional trade show booth rental and exhibit services in Las Vegas',
							'status' => 1,
							'topbannertitle' => 'Trade Show Booth Rental and Exhibits in Las Vegas',
							'whychoosetitle' => 'Why Choose Our Las Vegas Trade Show Services',
							'whychoosedesc' => 'Expert trade show booth rental and exhibit solutions in Las Vegas',
							'infotitleone' => 'Professional Booth Design',
							'infodesc' => 'Custom booth designs tailored for Las Vegas trade shows',
							'infotitletwo' => 'Reliable Rental Services',
							'infodesctwo' => 'Trusted booth rental services in Las Vegas',
							'infotitlethree' => 'Local Support',
							'infodescthree' => 'Local support and setup services in Las Vegas',
							'botfaqtitle' => 'Frequently Asked Questions - Las Vegas',
							'datatradeshow' => $datatradeshow,
							'faqconent' => [],
							'created_at' => now(),
							'updated_at' => now()
						]
					]);
				}
				
				$city = majorcitymodel::where('url', $boothSizeUrl)->where('status', 1)->first();
				
				if (!$city) {
					return response()->json([
						'success' => false,
						'message' => 'City not found'
					], 404);
				}
				$cityresult = $city->toArray();
				$cityid = $cityresult['id'];
				$citynewid = table_city::where('value', $cityresult['cityid'])->get();
				$cityres = $citynewid->toArray();
				$faqconent = cityfaq::where('cityid', $cityid)->get();
				$datatradeshow = DB::table('tradeshows')
					->select('tradeshows.*', 'table_country.name as country', 'table_city.name as city','fair_category.category_name')
					->leftJoin('table_country' , 'tradeshows.country_id','=','table_country.id')
					->leftJoin('table_city' , 'tradeshows.city_id', '=', 'table_city.id')
					->leftJoin('fair_category' , 'tradeshows.fair_category', '=', 'fair_category.id')
					->where([['tradeshows.status', '1'], ['city_id', $cityres[0]['id']]])
					->orderby('id', 'DESC')
					->limit('3')
					->get();
				  
				  
				return response()->json([
					'success' => true,
					'type' => 'city',
					'data' => [
						'id' => $city->id,
						'name' => $city->cityname,
						'display_name' => $city->citydisplay,
						'url' => $city->url,
						'toptitle' => $city->toptitle ?? '',
						'topdesc' => $city->topdesc ?? '',
						'status' => $city->status,
						'citybanner'=>$city->citybanner,
						'topbannertitle' => $city->topbannertitle,
						'whychoosetitle' => $city->whychoosetitle,
						'whychoosedesc' => $city->whychoosedesc,
						'infotitleone' => $city->infotitleone,
						'infodesc' => $city->infodesc,
						'infotitletwo' => $city->infotitletwo,
						'infodesctwo' => $city->infodescthree,
						'infotitlethree' => $city->infotitlethree,
						'infodescthree' => $city->infodescthree,
						'botfaqtitle' => $city->botfaqtitle,
						'metatitle' => $city->metatitle,
						'metadesc' => $city->metadesc,
						'datatradeshow' => $datatradeshow,
						'faqconent' => $faqconent,
						'created_at' => $city->created_at,
						'updated_at' => $city->updated_at
					]
				]);
			} catch (\Exception $e) {
				return response()->json([
					'success' => false,
					'message' => 'Error retrieving city data'
				], 500);
			}
		}
	}
	
	/**
	 * Get exhibition stand data for Europe countries
	 * 
	 * @param string $boothSizeUrl
	 * @return array|null
	 */
	private function getExhibitionStandData($boothSizeUrl)
	{
		$exhibitionStands = [
			'exhibition-stand-germany' => [
				'name' => 'Germany',
				'display_name' => 'Germany',
				'type' => 'Europe'
			],
			'exhibition-stand-spain' => [
				'name' => 'Spain',
				'display_name' => 'Spain',
				'type' => 'Europe'
			],
			'exhibition-stand-france' => [
				'name' => 'France',
				'display_name' => 'France',
				'type' => 'Europe'
			],
			'exhibition-stand-united-kingdom' => [
				'name' => 'United Kingdom',
				'display_name' => 'United Kingdom',
				'type' => 'Europe'
			],
			'exhibition-stand-netherlands' => [
				'name' => 'Netherlands',
				'display_name' => 'Netherlands',
				'type' => 'Europe'
			],
			'exhibition-stand-switzerland' => [
				'name' => 'Switzerland',
				'display_name' => 'Switzerland',
				'type' => 'Europe'
			],
			'exhibition-stand-italy' => [
				'name' => 'Italy',
				'display_name' => 'Italy',
				'type' => 'Europe'
			],
			'exhibition-stand-austria' => [
				'name' => 'Austria',
				'display_name' => 'Austria',
				'type' => 'Europe'
			]
		];
		
		if (isset($exhibitionStands[$boothSizeUrl])) {
			$data = $exhibitionStands[$boothSizeUrl];
			return [
				'id' => 0,
				'name' => $data['name'],
				'display_name' => $data['display_name'],
				'url' => $boothSizeUrl,
				'type' => $data['type'],
				'toptitle' => "Exhibition Stand Services in {$data['display_name']}",
				'topdesc' => "Professional exhibition stand services and booth rental in {$data['display_name']}",
				'status' => 1,
				'topbannertitle' => "Exhibition Stand Services in {$data['display_name']}",
				'whychoosetitle' => "Why Choose Our {$data['display_name']} Exhibition Services",
				'whychoosedesc' => "Expert exhibition stand and booth rental solutions in {$data['display_name']}",
				'infotitleone' => 'Professional Stand Design',
				'infodesc' => "Custom exhibition stand designs for {$data['display_name']}",
				'infotitletwo' => 'Reliable Services',
				'infodesctwo' => "Trusted exhibition services in {$data['display_name']}",
				'infotitlethree' => 'Local Support',
				'infodescthree' => "Local support and setup services in {$data['display_name']}",
				'botfaqtitle' => "Frequently Asked Questions - {$data['display_name']}",
				'datatradeshow' => [],
				'faqconent' => [],
				'created_at' => now(),
				'updated_at' => now()
			];
		}
		
		return null;
	}

	/**
	 * Track click on booth design
	 * 
	 * @param Request $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function trackClick(Request $request)
	{
		try {
			$productId = $request->input('product_id'); // This can be ID, skucode, or url
			$boothSize = $request->input('booth_size');
			
			if (!$productId) {
				return response()->json([
					'success' => false,
					'message' => 'Product ID is required'
				], 400);
			}

			// Find the rental exhibition by ID, skucode, or url
			$rental = DB::table('rentalexhibitions')
				->where(function($query) use ($productId) {
					$query->where('id', $productId)
						->orWhere('skucode', $productId)
						->orWhere('url', $productId);
				})
				->where('status', '1')
				->first();

			if (!$rental) {
				return response()->json([
					'success' => false,
					'message' => 'Booth design not found'
				], 404);
			}

			// Increment click count
			DB::table('rentalexhibitions')
				->where('id', $rental->id)
				->increment('click_count', 1);

			// Get updated click count
			$updatedRental = DB::table('rentalexhibitions')
				->where('id', $rental->id)
				->first();

			return response()->json([
				'success' => true,
				'message' => 'Click tracked successfully',
				'click_count' => $updatedRental->click_count ?? 0
			]);
		} catch (\Exception $e) {
			return response()->json([
				'success' => false,
				'message' => 'Error tracking click: ' . $e->getMessage()
			], 500);
		}
	}

	/**
	 * Get click statistics for admin
	 * 
	 * @param Request $request
	 * @return \Illuminate\Http\JsonResponse
	 */
	public function getClickStatistics(Request $request)
	{
		try {
			$boothSize = $request->input('booth_size');
			$limit = $request->input('limit', 100);

			$query = DB::table('rentalexhibitions')
				->select(
					'id',
					'skucode',
					'boothsize',
					'url',
					'thumbnail',
					'click_count',
					'status'
				)
				->where('status', '1');

			if ($boothSize) {
				$query->where('boothsize', $boothSize);
			}

			$statistics = $query->orderBy('click_count', 'DESC')
				->orderBy('skucode', 'ASC')
				->limit($limit)
				->get();

			$totalClicks = DB::table('rentalexhibitions')
				->where('status', '1')
				->sum('click_count');

			return response()->json([
				'success' => true,
				'data' => $statistics,
				'total_clicks' => $totalClicks,
				'total_designs' => $statistics->count()
			]);
		} catch (\Exception $e) {
			return response()->json([
				'success' => false,
				'message' => 'Error retrieving statistics: ' . $e->getMessage()
			], 500);
		}
	}
}  