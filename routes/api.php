<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/home', 'App\\Http\\Controllers\\Api\\HomeController@index');
Route::get('/portfolios', 'App\\Http\\Controllers\\Api\\PortfolioApiController@index');

Route::get('/images/web/{filename}', 'App\\Http\\Controllers\\Api\\ImageController@serveWebImage');
Route::get('/images/portfolio/{filename}', 'App\\Http\\Controllers\\Api\\ImageController@servePortfolioImage');
Route::get('/images/uploads/{folder}/{filename}', 'App\\Http\\Controllers\\Api\\ImageController@serveUploadImage');

Route::get('/rental/booth-size', 'App\\Http\\Controllers\\Api\\RentalApiController@getBoothSizePageData');
Route::get('/rental/booth-size/{boothSize}/{subUrl?}', 'App\\Http\\Controllers\\Api\\RentalApiController@getBoothSizePageByPath');
Route::post('/rental/track-click', 'App\\Http\\Controllers\\Api\\RentalApiController@trackClick');
Route::get('/rental/click-statistics', 'App\\Http\\Controllers\\Api\\RentalApiController@getClickStatistics');

Route::prefix('cities')->group(function () {
	Route::get('/major-exhibiting', 'App\\Http\\Controllers\\Api\\CityApiController@getMajorExhibitingCities');
	Route::get('/all', 'App\\Http\\Controllers\\Api\\CityApiController@getAllCities');
	Route::get('/region/{region}', 'App\\Http\\Controllers\\Api\\CityApiController@getCitiesByRegion');
	Route::get('/city/{slug}', 'App\\Http\\Controllers\\Api\\CityApiController@getCityBySlug');
});

Route::prefix('upcoming-trade-shows')->group(function () {
	Route::get('/', 'App\\Http\\Controllers\\Api\\TradeShowApiController@getUpcomingTradeShows');
	Route::get('/{slug}', 'App\\Http\\Controllers\\Api\\TradeShowApiController@getTradeShowBySlug');
});

Route::get('/upcoming-trade-show', 'App\\Http\\Controllers\\Api\\TradeShowApiController@getUpcomingTradeShows');

Route::prefix('trade-shows')->group(function () {
	Route::get('/', 'App\\Http\\Controllers\\Api\\TradeShowApiController@getAllTradeShows');
	Route::get('/{slug}', 'App\\Http\\Controllers\\Api\\TradeShowApiController@getTradeShowBySlug');
});

Route::prefix('trade-show-booth-rentals')->group(function () {
	Route::get('/', 'App\\Http\\Controllers\\Api\\TradeShowBoothRentalController@getTradeShowBoothRentalData');
	Route::post('/search', 'App\\Http\\Controllers\\Api\\TradeShowBoothRentalController@searchBoothRentals');
	Route::post('/search-html', 'App\\Http\\Controllers\\Api\\TradeShowBoothRentalController@searchBoothsHtml');
	Route::get('/booth/{id}', 'App\\Http\\Controllers\\Api\\TradeShowBoothRentalController@getBoothRentalDetails');
	Route::get('/cities', 'App\\Http\\Controllers\\Api\\TradeShowBoothRentalController@getCitiesByRegion');
});

Route::get('/test', function() {
	return response()->json([
		'success' => true,
		'message' => 'API is working correctly',
		'timestamp' => now()
	]);
});

Route::prefix('blog')->group(function () {
	Route::get('/', 'App\\Http\\Controllers\\Api\\BlogApiController@index');
	Route::get('', 'App\\Http\\Controllers\\Api\\BlogApiController@index');
	Route::get('/{slug}', 'App\\Http\\Controllers\\Api\\BlogApiController@show');
});

Route::prefix('forms')->group(function () {
	Route::post('/contact', 'App\\Http\\Controllers\\Api\\FormApiController@contact');
	Route::post('/quotation', 'App\\Http\\Controllers\\Api\\FormApiController@quotation');
	Route::post('/design', 'App\\Http\\Controllers\\Api\\FormApiController@design');
	Route::post('/schedule-call', 'App\\Http\\Controllers\\Api\\FormApiController@scheduleCall');
	Route::post('/blog', 'App\\Http\\Controllers\\Api\\FormApiController@blog');
	// CORS preflight
	Route::options('/{any?}', function() {
		return response('', 204)
			->header('Access-Control-Allow-Origin', '*')
			->header('Access-Control-Allow-Methods', 'POST, OPTIONS')
			->header('Access-Control-Allow-Headers', 'Content-Type, Authorization');
	})->where('any', '.*');
});

Route::get('/major-exhibiting-cities', 'App\\Http\\Controllers\\Api\\CityApiController@getMajorExhibitingCities');
Route::get('/cities', 'App\\Http\\Controllers\\Api\\CityApiController@getAllCities');
Route::get('/city/{slug}', 'App\\Http\\Controllers\\Api\\CityApiController@getCityBySlug');

Route::get('/{boothSizeUrl}', 'App\\Http\\Controllers\\Api\\RentalApiController@getBoothSizePageByUrl')
	->where('boothSizeUrl', '^(?!blog$|cities$|trade-shows$|upcoming-trade-shows$|images$|rental$|test$|home$|user$|trade-show-booth-rentals$|major-exhibiting-cities$|city$).+');
