<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\portfolio;
use DB;

class PortfolioController extends Controller
{
	//
	public function index()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			$data = portfolio::get();
			$sequencedata = DB::table('portfolios')
			->select('sequence')
			->get();
			return view('admin.view-portfolio', compact('data','sequencedata'));
		}
	}
	public function createportfolio()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			return view('admin.add-portfolio');
		}
	}
	public function insertportfolio(Request $request)
	{
		if($request->hasfile('thumbnail')){
			$thumbimg = time() . '.' . $request['thumbnail']->getClientOriginalExtension();
			base_path() . '\\public\\uploads\\portfolio';
			$request['thumbnail']->move(base_path() . '/public/uploads/portfolio', $thumbimg);
		}else{
			$thumbimg ='';
		}
		$data = array(
			'thumbnail'  => $thumbimg,
			'alttag'     => $request->input('alttag'),
			'sequence'     => $request->input('sequence'),
			'status'     => '1',
		);
		$insert = portfolio::insert($data);
		if($insert > 0){
			return redirect('admin-panel/view-portfolio')->with('createsuccess','Portfolio Created successfully!');
		}
	}
	public function updateSequence(Request $request)
	{
		$id = $request->input('pid');
		$oldvalue = $request->input('seqnc');
		$newvalue = $request->input('setsequence');
		$data = array(
			'sequence'   => $newvalue,
		);
		$old_data = array(
			'sequence'   => $oldvalue,
		);
		portfolio::where('sequence', $newvalue)->update($old_data);
		portfolio::where('id', $id)->update($data);
		return redirect('admin-panel/view-portfolio');
	}
	public function deleteportfolio()
	{
		$id = $_GET['id'];
		$imgid = $_GET['imgid'];
		$path = base_path() . '/public/uploads/portfolio/'.$imgid;
		if(!empty($imgid)){
			if(file_exists($path))
			{
				unlink($path);
			}
		}
		$delete = portfolio::where('id', $id)->delete();
		if($delete > 0)
		{
			return redirect('admin-panel/view-portfolio')->with('deltesuccess','Item Deleted successfully!');
		}
	}
	public function eidtportfolio()
	{
		$id = $_GET['id'];
		$data = portfolio::where('id', $id)->get();
		return view('admin.edit-portfolio', compact('data'));
	}
	public function updateportfolio(Request $request)
	{
		$id = $request->input('pid');
		
		if($request->hasfile('thumbnail')){
			$thumbimg = time() . '.' . $request['thumbnail']->getClientOriginalExtension();
			base_path() . '\\public\\uploads\\blog';
			$request['thumbnail']->move(base_path() . '/public/uploads/portfolio', $thumbimg);
		}else{
			$thumbimg = $request->input('oldthumb');
		}
		$data = array(
			'thumbnail'  => $thumbimg,
			'alttag'     => $request->input('alttag'),
			'sequence'     => $request->input('sequence'),
			'status'     => '1',
		);
		$update = portfolio::where('id', $id)->update($data);
		if($update<0){
			echo "<script>alert('Warning! Something Went Wrong..');</script>";
			return redirect('admin-panel/view-portfolio')->with('createfail','Portfolio Created successfully!');
		}else{
			return redirect('admin-panel/view-portfolio')->with('createsuccess','Portfolio Created successfully!');
		}
	}
}


