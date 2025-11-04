<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/clear-cache', function() {
	$exitCode = Artisan::call('cache:clear');
	$exitCode = Artisan::call('config:cache');
	return 'DONE';
});

Route::get('/', function () {
	return redirect('admin-panel');
});

// moved catch-all dynamic route to bottom so specific routes match first

Route::get('/404', function () {
	abort('404');
});

Route::get('upcoming-trade-show', 'App\\Http\\Controllers\\admin\\TradeshowController@viewfrontpage')->name('upcoming-trade-show');
Route::get('upcoming-trade-show/page/{page}', 'App\\Http\\Controllers\\admin\\TradeshowController@viewfrontpage')->name('upcoming-trade-show');

Route::get('/admin-panel', 'App\\Http\\Controllers\\admin\\LoginController@index');
Route::post('postlogin', 'App\\Http\\Controllers\\admin\\LoginController@userlogin')->name('postlogin');
Route::get('logout', 'App\\Http\\Controllers\\admin\\LoginController@userlogout');
Route::get('admin-panel/dashboard', 'App\\Http\\Controllers\\admin\\LoginController@viewdashboard');

Route::get('admin-panel/view-navigation', 'App\\Http\\Controllers\\admin\\PageController@index');
Route::get('admin-panel/create-navigation', 'App\\Http\\Controllers\\admin\\PageController@creatnavigation');
Route::post('insert-navigation', 'App\\Http\\Controllers\\admin\\PageController@insertNavigation')->name('insert-navigation');
Route::get('admin-panel/edit-navigation', 'App\\Http\\Controllers\\admin\\PageController@editNavigation');
Route::post('update-navigation', 'App\\Http\\Controllers\\admin\\PageController@updateNavigation')->name('update-navigation');
Route::get('delete-navigation', 'App\\Http\\Controllers\\admin\\PageController@deleteNavigation');

Route::get('admin-panel/view-rentalexhibition', 'App\\Http\\Controllers\\admin\\RentalController@index');
Route::get('admin-panel/create-rentalexhibition', 'App\\Http\\Controllers\\admin\\RentalController@createRentalexhibition');
Route::post('insert-rentalexhibition', 'App\\Http\\Controllers\\admin\\RentalController@insertRentalexhibition')->name('insert-rentalexhibition');
Route::get('admin-panel/edit-rentalexhibition', 'App\\Http\\Controllers\\admin\\RentalController@editRentalexhibition');
Route::post('update-rentalexhibition', 'App\\Http\\Controllers\\admin\\RentalController@updateRentalexhibition')->name('update-rentalexhibition');
Route::get('deleterentalexhibition', 'App\\Http\\Controllers\\admin\\RentalController@deleteRentalexhibitions');
Route::get('deletemultiimg', 'App\\Http\\Controllers\\admin\\RentalController@deleteMultipleimage');

Route::get('admin-panel/view-majorcity', 'App\\Http\\Controllers\\admin\\MajorcityController@index');
Route::get('admin-panel/create-majorcity', 'App\\Http\\Controllers\\admin\\MajorcityController@createmjorcity');
Route::post('insert-majorcity', 'App\\Http\\Controllers\\admin\\MajorcityController@insertmjorcity')->name('insert-majorcity');
Route::get('admin-panel/edit-servicearea', 'App\\Http\\Controllers\\admin\\MajorcityController@editmjorcity');
Route::post('update-majorcity', 'App\\Http\\Controllers\\admin\\MajorcityController@updatemjorcity')->name('update-majorcity');
Route::get('admin-panel/add-faq', 'App\\Http\\Controllers\\admin\\MajorcityController@addFaq');
Route::post('insert-majorcitytab', 'App\\Http\\Controllers\\admin\\MajorcityController@insertfaq')->name('insert-majorcitytab');
Route::get('admin-panel/edit-faq', 'App\\Http\\Controllers\\admin\\MajorcityController@editfaq');
Route::post('update-majorcityfaq', 'App\\Http\\Controllers\\admin\\MajorcityController@updatefaq')->name('update-majorcityfaq');

Route::get('admin-panel/view-blog', 'App\\Http\\Controllers\\admin\\BlogController@index');
Route::get('admin-panel/create-blog', 'App\\Http\\Controllers\\admin\\BlogController@addblog');
Route::post('insert-blog', 'App\\Http\\Controllers\\admin\\BlogController@insertblog')->name('insert-blog');
Route::get('delete-blog', 'App\\Http\\Controllers\\admin\\BlogController@deleteblog');
Route::get('admin-panel/edit-blog', 'App\\Http\\Controllers\\admin\\BlogController@eidtblog');
Route::post('update-blog', 'App\\Http\\Controllers\\admin\\BlogController@updateblog')->name('update-blog');
Route::get('blog', 'App\\Http\\Controllers\\admin\\BlogController@viewfrontblog')->name('blog');
Route::get('blog/page/{page}', 'App\\Http\\Controllers\\admin\\BlogController@viewfrontblog')->name('blog');

Route::get('admin-panel/view-tradeshow', 'App\\Http\\Controllers\\admin\\TradeshowController@index');
Route::get('admin-panel/addtradeshow', 'App\\Http\\Controllers\\admin\\TradeshowController@addTradeshow');
Route::post('insert-tradeshow', 'App\\Http\\Controllers\\admin\\TradeshowController@insertTradeshow')->name('insert-tradeshow');
Route::get('admin-panel/edit-tradeshow', 'App\\Http\\Controllers\\admin\\TradeshowController@editTradeshow');
Route::post('update-tradeshow', 'App\\Http\\Controllers\\admin\\TradeshowController@updateTradeshow')->name('update-tradeshow');
Route::get('delete-tradeshow','App\\Http\\Controllers\\admin\\TradeshowController@deleteTradeshow');

Route::get('admin-panel/view-portfolio','App\\Http\\Controllers\\admin\\PortfolioController@index');
Route::get('admin-panel/create-portfolio','App\\Http\\Controllers\\admin\\PortfolioController@createportfolio');
Route::post('insert-portfolio','App\\Http\\Controllers\\admin\\PortfolioController@insertportfolio')->name('insert-portfolio');
Route::post('update-sequence','App\\Http\\Controllers\\admin\\PortfolioController@updateSequence')->name('update-sequence');
Route::get('admin-panel/delete-portfolio','App\\Http\\Controllers\\admin\\PortfolioController@deleteportfolio');
Route::get('admin-panel/edit-portfolio','App\\Http\\Controllers\\admin\\PortfolioController@eidtportfolio');
Route::post('update-portfolio','App\\Http\\Controllers\\admin\\PortfolioController@updateportfolio')->name('update-portfolio');

Route::post('getboothquote','App\\Http\\Controllers\\admin\\MailControllerr@saveboothquotepopup')->name('getboothquote');
Route::get('thank-you', 'App\\Http\\Controllers\\admin\\FormController@thankyou');
Route::post('schedulcall','App\\Http\\Controllers\\admin\\MailControllerr@saveschedulcall')->name('schedulcall');
Route::post('filterajax', 'App\\Http\\Controllers\\admin\\TradeshowController@filterTradeshow')->name('filterajax');
Route::post('threed-design','App\\Http\\Controllers\\admin\\MailControllerr@save3ddesignform')->name('threed-design');
Route::post('getboothdetail','App\\Http\\Controllers\\admin\\FormController@saveboothdetailform')->name('getboothdetail');
Route::post('getcontactform','App\\Http\\Controllers\\admin\\MailControllerr@saveContactform')->name('getcontactform');
Route::post('getsearchbooth','App\\Http\\Controllers\\admin\\RentalController@searchboothsizes')->name('getsearchbooth');
Route::post('blogform','App\\Http\\Controllers\\admin\\MailControllerr@saveblogform')->name('blogform');
Route::post('home-form','App\\Http\\Controllers\\admin\\MailControllerr@savehomeform')->name('home-form');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';

// Catch-all dynamic front routes (must remain last)
Route::get('{mainurl?}/{suburl?}', function ($mainurl = null, $suburl = null) {
	$rentalboothurl = \App\Models\navigation::where([["p_slug", $mainurl], ["parent", "2"]])->get();
	$rentalbootharray = $rentalboothurl->toArray();

	if(!empty($rentalbootharray)){
		$rentalboothslug = $rentalbootharray[0]['p_slug'];
		$navgid = $rentalbootharray[0]['id'];
	} else {
		$rentalboothslug = '';
		$navgid = '';
	}

	$boothdetailurl = \App\Models\rentalexhibition::where([["url", $suburl]])->get();
	$boothdetailarray = $boothdetailurl->toArray();

	$majorcityurl = \App\Models\majorcitymodel::where('url', $mainurl)->get();
	$majorcityarray = $majorcityurl->toArray();

	$blogurl = \App\Models\blog::where('url', $suburl)->get();
	$blogarray = $blogurl->toArray();

	$tradeshowurl = \App\Models\tradeshow::where('slug', $suburl)->get();
	$tradeshowarray = $tradeshowurl->toArray();

	if(!empty($boothdetailarray)){
		if($mainurl == $rentalboothslug && $suburl == strtolower($boothdetailarray[0]['url'])){
			return app('App\\Http\\Controllers\\admin\\RentalController')->viewboothdetail();
		}
	} else if(!empty($rentalbootharray)){
		if($mainurl == $rentalboothslug && !empty($rentalboothslug) && empty($suburl)){
			return app('App\\Http\\Controllers\\admin\\RentalController')->viewboothsizepage();
		}
	} else if(!empty($majorcityarray)){
		if($mainurl == $majorcityarray[0]['url']){
			return app('App\\Http\\Controllers\\admin\\MajorcityController')->viewmajorcities();
		}
	} else if(!empty($blogarray) && isset($blogarray[0]['url'])){
		if($mainurl == 'blog' && $suburl == $blogarray[0]['url']){
			return app('App\\Http\\Controllers\\admin\\BlogController')->viewblogdetail();
		}
	} else if(!empty($tradeshowarray)){
		if($mainurl == 'upcoming-trade-show' && $suburl == $tradeshowarray[0]['slug']){
			return app('App\\Http\\Controllers\\admin\\TradeshowController')->viewtradeshowdetail();
		}
	} else {
		return app('App\\Http\\Controllers\\admin\\PageController')->viewpages();
	}
	abort(404);
})->where(['mainurl' => '.*', 'suburl' => '.*']);

