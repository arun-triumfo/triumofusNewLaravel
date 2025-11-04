<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\table_city;
use App\Models\table_country;
use App\Models\majorcitymodel;
use App\Models\citytabdata;
use App\Models\navigation;
use App\Models\cityfaq;
use DB;

class MajorcityController extends Controller
{
	public function index()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			$data = majorcitymodel::get();
			return view('admin.view-majorcity', compact('data'));
		}
	}
	public function createmjorcity()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			$city = table_city::where([['country_id', '229'], ['status', 'active'], ['displayonpage', '1']])->get();
			return view('admin.create-majorcity', compact('city'));
		}
	}
	public function insertmjorcity(Request $request)
	{
		$thumbimg = '';
		if($request->hasfile('thumbnail')){
			$thumbimg = time() . '.' . $request['thumbnail']->getClientOriginalExtension();
			$request['thumbnail']->move(base_path() . '/public/uploads/majorcity', $thumbimg);
		}
		$slugdata = $request->input('cityname');
		$slug = strtr($slugdata, '-', ' ');
		$data = [
			'countryid'   => $request->input('countryid'),
			'cityid'      => $request->input('cityname'),
			'citydisplay' => ucwords($slug),
			'url'         => 'trade-show-booth-rental-and-exhibits-'.$slugdata,
			'toptitle'    => $request->input('toptitle'),
			'topdesc'     => $request->input('topdesc'),
			'whychoosetitle' => $request->input('rntltitle'),
			'whychoosedesc'  => $request->input('rntldesc'),
			'citybanner'     => $thumbimg,
			'cityalt'        => $request->input('alttag'),
			'botfaqtitle'    => $request->input('faqtitle'),
			'metatitle'      => $request->input('metatitle'),
			'metadesc'       => $request->input('metadesc'),
			'status'         => '1',
			'createdby'      => session('username'),
		];
		$insertcitydata = majorcitymodel::insert($data);
		if($insertcitydata > 0){
			return redirect('admin-panel/view-majorcity')->with('updatesuccess','Item Added successfully!');
		}
	}
	public function editmjorcity()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			$id = $_GET['id'];
			$majorcitydata = majorcitymodel::where('id', $id)->get();
			$city = table_city::where([['country_id', '229'], ['status', 'active'], ['displayonpage', '1']])->get();
			$tabdata = citytabdata::where('cityid', $id)->get();
			return view('admin.edit-majorcity', compact('city','majorcitydata', 'tabdata'));
		}
	}
	public function updatemjorcity(Request $request)
	{
		$id = $request->input('pid');
		$thumbimg = $request->input('oldthumb');
		if($request->hasfile('thumbnail')){
			$thumbimg = time() . '.' . $request['thumbnail']->getClientOriginalExtension();
			$request['thumbnail']->move(base_path() . '/public/uploads/majorcity', $thumbimg);
		}
		$slugdata = $request->input('cityname');
		$slug = strtr($slugdata, '-', ' ');
		$data = [
			'countryid'   => $request->input('countryid'),
			'cityid'      => $request->input('cityname'),
			'citydisplay' => ucwords($slug),
			'url'         => 'trade-show-booth-rental-and-exhibits-'.$slugdata,
			'toptitle'    => $request->input('toptitle'),
			'topdesc'     => $request->input('topdesc'),
			'whychoosetitle' => $request->input('rntltitle'),
			'whychoosedesc'  => $request->input('rntldesc'),
			'citybanner'     => $thumbimg,
			'cityalt'        => $request->input('alttag'),
			'botfaqtitle'    => $request->input('faqtitle'),
			'metatitle'      => $request->input('metatitle'),
			'metadesc'       => $request->input('metadesc'),
			'updatedby'      => session('username'),
			'status'         => '1',
		];
		$update = majorcitymodel::where('id', $id)->update($data);
		if($update > 0){
			return redirect('admin-panel/view-majorcity')->with('updatesuccess','Item Updated successfully!');
		}
	}
	public function addFaq()
	{
		$id = $_GET['id'];
		$faqdata= cityfaq::where('cityid', $id)->get();
		return view('admin.addfaq', compact('id','faqdata'));
	}
	public function insertfaq(Request $request)
	{
		$pid = $request->input('pid');
		$faqtitle = $request->input('tabtitle', []);
		$faqdesc = $request->input('tabdesc', []);
		foreach($faqtitle as $key => $val){
			$faqdata = [
				'cityid'  => $pid,
				'faqtitle'=> $faqtitle[$key],
				'faqdesc' => $faqdesc[$key],
			];
			$insert = cityfaq::insert($faqdata);
		}
		if(!empty($insert)){
			return redirect('admin-panel/add-faq?id='.$pid);
		}
	}
	public function editfaq()
	{
		$id = $_GET['id'];
		$mainid = $_GET['mainid'];
		$faqdata = cityfaq::where('id', $id)->get();
		return view('admin.editfaq', compact('faqdata', 'mainid'));
	}
	public function updatefaq(Request $request)
	{
		$mainid = $request->input('mainid');
		$id = $request->input('pid');
		$data = [
			'faqtitle' => $request->input('tabtitle'),
			'faqdesc'  => $request->input('tabdesc'),
		];
		$update = cityfaq::where('id', $id)->update($data);
		if($update > 0){
			return redirect('admin-panel/add-faq?id='.$mainid);
		}
	}
}


