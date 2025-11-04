<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\navigation;
use App\Models\portfolio;
use App\Models\tradeshow;
use App\Models\majorcitymodel;
use App\Models\rentalexhibition;


class PageController extends Controller
{
	//
	public function index()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			$data = navigation::where('parent','0')->orderby('id','ASC')->get();
			$submenudata = DB::table('navigations as n1')
			->join('navigations as n2', 'n1.id', '=', 'n2.parent')
			->get();
			return view('admin.view-navigation', compact('data','submenudata'));
		}
	}
	public function creatnavigation()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			$parentdata = navigation::select('p_name','p_slug','id')->where('status','1')->get();
			return view('admin.create-navigation', compact('parentdata'));
		}
	}
	public function insertNavigation(Request $request){
		$slugurl = $request->input('slug');
		$sluginlowr = strtolower(htmlentities($slugurl));
		$slug = str_replace(" ", "-", $sluginlowr);
		if($request->hasfile('bannerimg')){
			$thumbimg = time() . '.' . $request['bannerimg']->getClientOriginalExtension();
			base_path() . '\\public\\uploads\\pagebanner';
			$request['bannerimg']->move(base_path() . '/public/uploads/pagebanner', $thumbimg);
		}else{
			$thumbimg ='';
		}
		$data = array(
			'p_name'           => $request->input('pagename'),
			'p_slug'           => $slug,
			'p_description'    => $request->input('pagedesc'),
			'parent'           => $request->input('menutype'),
			'has_child'        => $request->input('has_child'),
			'meta_title'       => $request->input('metatitle'),
			'meta_description' => $request->input('meta_desc'),
			'banner_img'       => $thumbimg,
			'banner_alt'       => $request->input('banner_alt'),
			'banner_shrtdesc'  => $request->input('shrtdesc'),
			'banner_title'     => $request->input('banner_title'),
			'menu_type'        => $request->input('menu_postion'),
			'created_by'       => session('username'),
			'status'           => '1',
		);
		$insert = navigation::insert($data);
		if($insert>0){
			return redirect('admin-panel/view-navigation');
		}else{
			echo"<script>alert('Oops.. Something Went Wrong');</script>";
		}
	}
	public function editNavigation()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			$id = $_GET['id'];
			$data = navigation::where('id', $id)->get();
			$parentdata = navigation::select('p_name','p_slug','id')->where('status','1')->get();
			return view('admin.edit-navigation', compact('data','parentdata'));
		}
	}
	public function updateNavigation(Request $request)
	{
		$id = $request->input('pid');
		$slugurl = $request->input('slug');
		$sluginlowr = strtolower(htmlentities($slugurl));
		$slug = str_replace(" ", "-", $sluginlowr);
		if($request->hasfile('bannerimg')){
			$thumbimg = time() . '.' . $request['bannerimg']->getClientOriginalExtension();
			base_path() . '\\public\\uploads\\pagebanner';
			$request['bannerimg']->move(base_path() . '/public/uploads/pagebanner', $thumbimg);
		}else{
			$thumbimg =$request->input('oldbanner');
		}
		$data = array(
			'p_name'           => $request->input('pagename'),
			'p_slug'           => $slug,
			'p_description'    => $request->input('pagedesc'),
			'parent'           => $request->input('menutype'),
			'has_child'        => $request->input('has_child'),
			'meta_title'       => $request->input('metatitle'),
			'meta_description' => $request->input('meta_desc'),
			'banner_img'       => $thumbimg,
			'banner_alt'       => $request->input('banner_alt'),
			'banner_shrtdesc'  => $request->input('shrtdesc'),
			'banner_title'     => $request->input('banner_title'),
			'menu_type'        => $request->input('menu_postion'),
			'updated_by'       => session('username'),
			'status'           => $request->input('status'),
		);
		$update = navigation::where('id', $id)->update($data);
		if($update>0){
			return redirect('admin-panel/view-navigation');
		}else{
			echo"<script>alert('Oops.. Something Went Wrong');</script>";
		}
	}
	public function deleteNavigation()
	{
		$id = $_GET['id'];
		$img = $_GET['bannerimg'];
		$path = base_path() . '/public/uploads/pagebanner/'.$img;
		if(!empty($img)){
			if(file_exists($path))
			{
				unlink($path);
			}
		}
		$delete = navigation::where('id', $id)->delete();
		if($delete > 0)
		{
			return redirect('admin-panel/view-navigation');
		}
	}
	//-----front End
	public function viewpages()
	{
		$url = $_SERVER['REQUEST_URI'];
		$arr = explode('/' , $url);
		$mainurl = $arr['1'];
		if(array_key_exists('2' , $arr)){
			$suburl = $arr['2'];
		}
		if(array_key_exists('3' , $arr)){
			$suburl = $arr['3'];
		}
		$mainmenu = navigation::where([['parent', '0'], ['status', '1'], ['menu_type', 'header']])->orderby('id', 'ASC')->get();
		$submenu = DB::table('navigations as n1') 
		->Join('navigations as n2','n1.id', '=', 'n2.parent')
		->where([['n1.menu_type','=','header'],['n1.status','=','1']])
		->get();
		if($mainurl == 'about-us'){
			$pagedata = navigation::where('p_slug', $mainurl)->get();
			return view('about-us', compact('mainmenu' , 'submenu', 'pagedata'));
		}elseif($mainurl == 'services'){
			$pagedata = navigation::where('p_slug', $mainurl)->get();
			return view('services', compact('mainmenu' , 'submenu', 'pagedata'));
		}elseif($mainurl == 'testimonials'){
			$pagedata = navigation::where('p_slug', $mainurl)->get();
			return view('testimonial', compact('mainmenu' , 'submenu', 'pagedata'));
		}elseif($mainurl == 'custom-exhibit-rental'){
			$pagedata = navigation::where('p_slug', $mainurl)->get();
			return view('custom-exhibit-rental', compact('mainmenu' , 'submenu', 'pagedata'));
		}elseif($mainurl == 'trade-show-booth-display-rentals'){
			$pagedata = navigation::where('p_slug', $mainurl)->get();
			$counttenbyten = rentalexhibition::where('boothsize', '10x10')->count();
			$counttenbytwnty = rentalexhibition::where('boothsize', '10x20')->count();
			$counttenbythirty = rentalexhibition::where('boothsize', '10x30')->count();
			$counttwntybytwnty = rentalexhibition::where('boothsize', '20x20')->count();
			$counttwntybythirty = rentalexhibition::where('boothsize', '20x30')->count();
			$counttwntybyfourty = rentalexhibition::where('boothsize', '20x40')->count();
			$countthirtybythirty = rentalexhibition::where('boothsize', '30x30')->count();
			$countthirtybyfourty = rentalexhibition::where('boothsize', '30x40')->count();
			$countfourtybyfourtyn = rentalexhibition::where('boothsize', '40x40')->count();
			$countfourtybyfifty = rentalexhibition::where('boothsize', '50x40')->count();
			return view('trade-show-booth-ideas', compact('mainmenu' , 'submenu', 'pagedata', 'counttenbyten', 'counttenbytwnty', 'counttenbythirty', 'counttwntybytwnty', 'counttwntybythirty', 'counttwntybyfourty', 'countthirtybythirty', 'countthirtybyfourty', 'countfourtybyfourtyn', 'countfourtybyfifty'));
		}elseif($mainurl == 'major-exhibiting-cities'){
			$pagedata = navigation::where('p_slug', $mainurl)->get();
			$citydata = DB::table('majorcitymodels')
			->select('citydisplay','url')
			->where('status','1')
			->get();
			return view('citylocation', compact('mainmenu' , 'submenu', 'pagedata','citydata'));
		}elseif($mainurl == 'portfolio'){
			$pagedata = navigation::where('p_slug', $mainurl)->get();
			$porfoliodata = portfolio::where('status', '1')->orderby('sequence', 'ASC')->get();
			return view('portfolio', compact('mainmenu' , 'submenu', 'pagedata','porfoliodata'));
		}elseif($mainurl == 'faq'){
			return view('faq', compact('mainmenu' , 'submenu'));
		}elseif($mainurl == 'privacy-policy'){
			return view('privacy', compact('mainmenu' , 'submenu'));
		}elseif($mainurl == 'get-free-3d-design'){
			return view('getfree-design', compact('mainmenu' , 'submenu'));
		}elseif($mainurl == 'get-booth-quotation'){
			return view('get-booth-design', compact('mainmenu' , 'submenu'));
		}elseif($mainurl == 'schedule-a-call'){
			return view('schedule-call', compact('mainmenu' , 'submenu'));
		}elseif($mainurl == 'exhibition-stand-spain'){
			return view('exhibitionstand-spain', compact('mainmenu' , 'submenu'));
		}elseif($mainurl == 'exhibition-stand-germany'){
			return view('exhibitionstand-germany', compact('mainmenu' , 'submenu'));
		}elseif($mainurl == 'exhibition-stand-france'){
			return view('exhibitionstand-france', compact('mainmenu' , 'submenu'));
		}elseif($mainurl == 'exhibition-stand-united-kingdom'){
			return view('exhibitionstand-unitedkingdom', compact('mainmenu' , 'submenu'));
		}elseif($mainurl == 'exhibition-stand-netherlands'){
			return view('exhibitionstand-netherlands', compact('mainmenu' , 'submenu'));
		}elseif($mainurl == 'exhibition-stand-switzerland'){
			return view('exhibitionstand-switzerland', compact('mainmenu' , 'submenu'));
		}elseif($mainurl == 'exhibition-stand-italy'){
			return view('exhibitionstand-italy', compact('mainmenu' , 'submenu'));
		}elseif($mainurl == 'exhibition-stand-austria'){
			return view('exhibitionstand-austria', compact('mainmenu' , 'submenu'));
		}elseif($mainurl == 'exhibition-stand-builders'){
			$datatradeshow = DB::table('tradeshows')
			->select('tradeshows.*', 'table_country.name as country', 'table_city.name as city','fair_category.category_name')
			->leftJoin('table_country' , 'tradeshows.country_id','=','table_country.id')
			->leftJoin('table_city' , 'tradeshows.city_id', '=', 'table_city.id')
			->leftJoin('fair_category' , 'tradeshows.fair_category', '=', 'fair_category.id')
			->where([['tradeshows.status', '1']])
			->orderby('id', 'DESC')
			->limit('9')
			->get();
			return view('exhibition-stand-builders', compact('mainmenu' , 'submenu','datatradeshow'));
		}elseif($mainurl == 'contact-us'){
			return view('contact', compact('mainmenu' , 'submenu'));
		}elseif($mainurl == 'trade-show-booth-rental-and-exhibits-las-vegas'){
			$datatradeshow = DB::table('tradeshows')
			->select('tradeshows.*', 'table_country.name as country', 'table_city.name as city','fair_category.category_name')
			->leftJoin('table_country' , 'tradeshows.country_id','=','table_country.id')
			->leftJoin('table_city' , 'tradeshows.city_id', '=', 'table_city.id')
			->leftJoin('fair_category' , 'tradeshows.fair_category', '=', 'fair_category.id')
			->where([['tradeshows.status', '1'], ['city_id', '1549']])
			->orderby('id', 'DESC')
			->limit('9')
			->get();
			return view('las-vegas', compact('mainmenu' , 'submenu', 'datatradeshow'));
		}elseif($mainurl == '/' || $mainurl == ''){
			$datatradeshow = DB::table('tradeshows')
			->select('tradeshows.*', 'table_country.name as country', 'table_city.name as city','fair_category.category_name')
			->leftJoin('table_country' , 'tradeshows.country_id','=','table_country.id')
			->leftJoin('table_city' , 'tradeshows.city_id', '=', 'table_city.id')
			->leftJoin('fair_category' , 'tradeshows.fair_category', '=', 'fair_category.id')
			->where('tradeshows.status', '1')
			->orderby('id', 'DESC')
			->limit('3')
			->get();
			return view('index' , compact('mainmenu', 'submenu','datatradeshow'));
		}else{
			return view('404', compact('mainmenu', 'submenu'));
		}
		
	}
}


