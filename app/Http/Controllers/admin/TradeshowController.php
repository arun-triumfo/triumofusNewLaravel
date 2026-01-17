<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\table_city;
use App\Models\table_country;
use App\Models\tradeshow;
use App\Models\navigation;
use App\Models\fair_category;

class TradeshowController extends Controller
{
	//
	public function index()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			$tradeshowdata = DB::table('tradeshows')
			->select('tradeshows.*', 'table_country.name as country', 'table_city.name as city','fair_category.category_name')
			->leftJoin('table_country' , 'tradeshows.country_id','=','table_country.id')
			->leftJoin('table_city' , 'tradeshows.city_id', '=', 'table_city.id')
			->leftJoin('fair_category' , 'tradeshows.fair_category', '=', 'fair_category.id')
			->orderBy('tradeshows.id', 'DESC')
			->get();
			return view('admin.tradeshow-list', compact('tradeshowdata'));
		} 
	}
	public function addTradeshow()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			// Filter countries to only US and UK
			$country = table_country::where('status','active')
				->where(function($q) {
					$q->where('name', 'LIKE', '%United States%')
						->orWhere('name', 'LIKE', '%US%')
						->orWhere('name', 'LIKE', '%USA%')
						->orWhere('name', 'LIKE', '%United Kingdom%')
						->orWhere('name', 'LIKE', '%UK%')
						->orWhere('name', '=', 'United States')
						->orWhere('name', '=', 'US')
						->orWhere('name', '=', 'USA')
						->orWhere('name', '=', 'United Kingdom')
						->orWhere('name', '=', 'UK');
				})
				->get();
			
			// Get country IDs for US and UK
			$countryIds = $country->pluck('id')->toArray();
			
			// Filter cities to only show cities from US and UK countries
			$city = table_city::where('status','active')
				->whereIn('country_id', $countryIds)
				->get();
			
			$faircat = fair_category::where('status','active')->get();
			return view('admin.add-tradeshow', compact('country','city','faircat'));
		} 
	}
	public function insertTradeshow(Request $request)
	{
		$slugdata = $request->input('slug');
		$sluginlower = strtolower(htmlentities($slugdata));
		$slug = str_replace(' ', '-', $sluginlower);
		if($request->hasfile('eventlogo')){
			$logoimg = time() . '.' . $request['eventlogo']->getClientOriginalExtension();
			base_path() . '\\public\\uploads\\tradeshow';
			$request['eventlogo']->move(base_path() . '/public/uploads/tradeshow', $logoimg);
		}else{
			$logoimg ='';
		}
		if(!empty($request->input('tradecategry'))){
			$trade_cat = $request->input('tradecategry');
			$tradecat = implode(',', $trade_cat);
		}else{
			$tradecat='';
		}
		$data = [
			'event_name'      => $request->input('eventname'),
			'slug'            => $slug,
			'event_logo'      => $logoimg,
			'alt_tag'         => $request->input('alttag'),
			'fair_category'   => $tradecat,
			'start_date'      => $request->input('startdate'),
			'end_date'        => $request->input('enddate'),
			'country_id'      => $request->input('eventcountry'),
			'city_id'         => $request->input('eventcity'),
			'tradshow_title'  => $request->input('toptitle'),
			'description'     => $request->input('topdesc'),
			'bottom_title'    => $request->input('bottomtitle'),
			'bottom_desc'     => $request->input('botdesc'),
			'meta_title'      => $request->input('metatitle'),
			'meta_desc'       => $request->input('metadesc'),
			'created_by'      => session('username') ?? session('useremail') ?? 'Admin',
			'status'          => '1',
		];

		$insert = tradeshow::create($data);
		if($insert){
			return redirect('admin-panel/view-tradeshow')->with('createsuccess','Tradeshow Created successfully!');
		}else{
			echo "<script>alert('Oops.. Something went wrong');</script>";
		}
	}
	public function editTradeshow()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			$id= $_GET['id'];
			$tradedata = tradeshow::where('id', $id)->get();
			$item = $tradedata->first();
			
			// Filter countries to only US and UK
			$country = table_country::where('status','active')
				->where(function($q) {
					$q->where('name', 'LIKE', '%United States%')
						->orWhere('name', 'LIKE', '%US%')
						->orWhere('name', 'LIKE', '%USA%')
						->orWhere('name', 'LIKE', '%United Kingdom%')
						->orWhere('name', 'LIKE', '%UK%')
						->orWhere('name', '=', 'United States')
						->orWhere('name', '=', 'US')
						->orWhere('name', '=', 'USA')
						->orWhere('name', '=', 'United Kingdom')
						->orWhere('name', '=', 'UK');
				})
				->get();
			
			// Get country IDs for US and UK
			$countryIds = $country->pluck('id')->toArray();
			
			// Filter cities to only show cities from US and UK countries
			// Also include the currently selected city if it exists (even if not from US/UK)
			$cityQuery = table_city::where('status','active')
				->where(function($q) use ($countryIds, $item) {
					$q->whereIn('country_id', $countryIds);
					// Include current city if it exists
					if($item && $item->city_id) {
						$q->orWhere('id', $item->city_id);
					}
				});
			
			$city = $cityQuery->get();
			
			$faircat = fair_category::where('status','active')->get();
			return view('admin.edit-tradeshow', compact('tradedata','country','city','faircat'));
		} 
	}
	public function updateTradeshow(Request $request)
	{
		$id = $request->input('pid');
		$slugdata = $request->input('slug');
		$sluginlower = strtolower(htmlentities($slugdata));
		$slug = str_replace(' ', '-', $sluginlower);
		if($request->hasfile('fairlogo')){
			$logoimg = time() . '.' . $request['fairlogo']->getClientOriginalExtension();
			base_path() . '\\public\\uploads\\tradeshow';
			$request['fairlogo']->move(base_path() . '/public/uploads/tradeshow', $logoimg);
		}else{
			$logoimg = $request->input('oldfairlogo');
		}
		if(!empty($request->input('tradecategry'))){
			$trade_cat = $request->input('tradecategry');
			$tradecat = implode(',', $trade_cat);
		}else{
			$tradecat='';
		}
		
		$data = array(
			'event_name'      => $request->input('eventname'),
			'slug'            => $slug,
			'event_logo'      => $logoimg,
			'alt_tag'         => $request->input('alttag'),
			'fair_category'   => $tradecat,
			'start_date'      => $request->input('startdate'),
			'end_date'        => $request->input('enddate'),
			'country_id'      => $request->input('eventcountry'),
			'city_id'         => $request->input('eventcity'),
			'tradshow_title'  => $request->input('toptitle'),
			'sidebarLimit'  => $request->input('sidebarLimit'),
			'description'     => $request->input('topdesc'),
			'bottom_title'    => $request->input('bottomtitle'),
			'bottom_desc'     => $request->input('botdesc'),
			'meta_title'      => $request->input('metatitle'),
			'meta_desc'       => $request->input('metadesc'),
			'updated_by'      => session('username') ?? session('useremail') ?? 'Admin',
			'status'          => '1',
		);
		$update = tradeshow::where('id', $id)->update($data);
		if($update>0){
			return redirect('admin-panel/view-tradeshow')->with('createsuccess','Tradeshow Created successfully!');;
		}else{
			echo "<script>alert('Oops.. Something went wrong');</script>";
		}
	}
	public function deleteTradeshow()
	{
		$id = $_GET['id'];
		$imgid = $_GET['imgid'];
		$path = base_path() . '/public/uploads/tradeshow/'.$imgid;
		if(!empty($imgid)){
			if(file_exists($path))
			{
				unlink($path);
			}
		}
		$delete = tradeshow::where('id', $id)->delete();
		if($delete > 0)
		{
			return redirect('admin-panel/view-tradeshow')->with('deltesuccess','Item Deleted successfully!');
		}
	}
	//----Front View
	public function viewfrontpage($page = 1)
	{
		$tdoay = date('Y-m-d H:i:s');
		$mainmenu = navigation::where([['parent', '0'], ['status', '1'], ['menu_type', 'header']])->orderby('id', 'ASC')->get();
		$submenu = DB::table('navigations as n1') 
		->Join('navigations as n2','n1.id', '=', 'n2.parent')
		->where([['n1.menu_type','=','header'],['n1.status','=','1']])
		->get();
		$tradeshowdata = DB::table('tradeshows')
		->select('tradeshows.*', 'table_country.name as country', 'table_city.name as city','fair_category.category_name')
		->leftJoin('table_country' , 'tradeshows.country_id','=','table_country.id')
		->leftJoin('table_city' , 'tradeshows.city_id', '=', 'table_city.id')
		->leftJoin('fair_category' , 'tradeshows.fair_category', '=', 'fair_category.id')
		->where('tradeshows.start_date','>=', $tdoay)
		->orderBy('tradeshows.start_date','ASC')
		->paginate(10, array('*'), 'page', $page);
		return view('upcoming-tradeshow', compact('mainmenu', 'submenu','tradeshowdata'));
	}
	public function viewtradeshowdetail()
	{
		$url = $_SERVER['REQUEST_URI'];
		$arr = explode('/' , $url);
		$mainurl = $arr['1'];
		if(array_key_exists('2' , $arr)){
			$suburl = $arr['2'];
		}else if(array_key_exists('3' , $arr)){
			$suburl = $arr['3'];
		}else{
			$suburl = '';
		}
		$mainmenu = navigation::where([['parent', '0'], ['status', '1'], ['menu_type', 'header']])->orderby('id', 'ASC')->get();
		$submenu = DB::table('navigations as n1') 
		->Join('navigations as n2','n1.id', '=', 'n2.parent')
		->where([['n1.menu_type','=','header'],['n1.status','=','1']])
		->get();
		$tradeshowdata = DB::table('tradeshows')
		->select('tradeshows.*', 'table_country.name as country', 'table_city.name as city','fair_category.category_name')
		->leftJoin('table_country' , 'tradeshows.country_id','=','table_country.id')
		->leftJoin('table_city' , 'tradeshows.city_id', '=', 'table_city.id')
		->leftJoin('fair_category' , 'tradeshows.fair_category', '=', 'fair_category.id')
		->where('tradeshows.slug', '=', $suburl)
		->get();
		
		  $sidebarLimit = DB::table('tradeshows')
		->where('tradeshows.slug', '=', $suburl)
		->value('sidebarLimit');
	
		$rltdtrdshowdata = DB::table('tradeshows')
		->select('tradeshows.*', 'table_country.name as country', 'table_city.name as city','fair_category.category_name')
		->leftJoin('table_country' , 'tradeshows.country_id','=','table_country.id')
		->leftJoin('table_city' , 'tradeshows.city_id', '=', 'table_city.id')
		->leftJoin('fair_category' , 'tradeshows.fair_category', '=', 'fair_category.id')
		->where('tradeshows.slug', '!=', $suburl)
		->inRandomOrder()
		->orderBy('id', 'DESC')
		->limit($sidebarLimit ?? 5)
		->get();
		return view('tradeshow-detail', compact('mainmenu', 'submenu', 'tradeshowdata', 'rltdtrdshowdata'));
	}
	public function filterTradeshow(Request $request)
	{
		$countrydata = table_country::where('status', '=', 'active')->get(); 
		$citydata = table_city::where('status', '=', 'active')->get();
		$searchtext = $request->input('datasearch');
		$output='';
		$searchresult = tradeshow::where('event_name', 'LIKE', '%' . $searchtext . '%')->get();
		$result = $searchresult->toArray();
		if(!empty($result)){
			foreach($searchresult as $key => $row){
				$strtdate= date('d', strtotime($row->start_date));
				$endate= date('d', strtotime($row->end_date));
				$monthdata = date('M Y', strtotime($row->end_date));
				
				$output .='<div class="col-lg-6 col-12">';
				$output .='<div class="service-box">';
				$output .='<img src="'.url("uploads/tradeshow").'/'.$row->event_logo.'" class="img-fluid"  alt="{{ $row->alt_tag }}">';
				$output .='<div class="service-text">';
				$output .='<a href="'.url("/upcoming-trade-show").'/'.$row->slug.'" class="head">'.$row->event_name.'</a>';
				$output .='<div class="location"><i class="fas fa-map-marker-alt"></i> <p>';
					foreach($countrydata as $rowcountry){
						if($rowcountry->id == $row->country_id){
							$output .=$rowcountry->name;
						}
					}
				$output .=' | ';
					foreach($citydata as $rowcity){
						if($rowcity->id == $row->city_id){
							$output .=$rowcity->name;
						}
					}
				$output .='</p></div>';
				$output .='<div class="location"><i class="far fa-calendar-alt"></i><p>'.$strtdate.' - '.$endate.' '.$monthdata.'</p></div>';
				 $output .='<div class="nexbtn"><a href="'.url("/upcoming-trade-show").'/'.$row->slug.'/">View Fair Detail</a></div>';
				$output .='</div>';
				$output .='</div>';
				$output .='</div>';
			}
			return Response($output); 
		}else{
		   $noresult = '<div class="noresult">
			   <div class="caption"><span>Oops!</span> The Trade Show you are looking for is unavailable right now. <br>Kindly come back later.</div>
			   <div class="getquoteebg"><a href="'.url("/").'/upcoming-trade-show/">View Other Trade Shows</a></div>
			 </div>';
		   return Response($noresult); 
		}
	}
}


