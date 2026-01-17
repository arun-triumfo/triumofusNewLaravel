<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\blog;
use App\Models\navigation;
use DB;

class BlogController extends Controller
{
	//
	public function index()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			$data = blog::orderBy('id', 'DESC')->get();
			return view('admin.view-blog', compact('data'));
		}
	}
	public function addblog()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			return view('admin.create-blog');
		}
	}
	public function insertblog(Request $request)
	{
		$slugdata = $request->input('url');
		$sluginlower = strtolower(htmlentities($slugdata));
		$slug = str_replace(' ', '-', $sluginlower);
		if($request->hasfile('thumbnail')){
			$thumbimg = time() . '.' . $request['thumbnail']->getClientOriginalExtension();
			base_path() . '\\public\\uploads\\blog';
			$request['thumbnail']->move(base_path() . '/public/uploads/blog', $thumbimg);
		}else{
			$thumbimg ='';
		}
		$data = [
			'url'         => $slug,
			'blogtitle'   => $request->input('blogtitle'),
			'blogdesc'    => $request->input('descrption'),
			'blogimg'     => $thumbimg,
			'alttag'      => $request->input('alttag'),
			'meta_title'  => $request->input('metatitle'),
			'metadesc'    => $request->input('metadesc'),
			'latestblog'  => $request->input('sidebarlimit'),
			'status'      => '1',
			'created_by'  => session('username') ?? session('useremail') ?? 'Admin',
		];

		// Use Eloquent create so timestamps (created_at) are auto-set
		$insert = blog::create($data);
		if(!$insert){
			echo "<script>alert('Warning! Something Went Wrong..');</script>";
			return redirect('admin-panel/view-blog')->with('createfail','Blog Created successfully!');
		}else{
			return redirect('admin-panel/view-blog')->with('createsuccess','Blog Created successfully!');
		}
	}
	public function deleteblog()
	{
		$id = $_GET['id'];
		$imgid = $_GET['imgid'];
		$path = base_path() . '/public/uploads/blog/'.$imgid;
		if(!empty($imgid)){
			if(file_exists($path))
			{
				unlink($path);
			}
		}
		$delete = blog::where('id', $id)->delete();
		if($delete > 0)
		{
			return redirect('admin-panel/view-blog')->with('deltesuccess','Item Deleted successfully!');
		}
	}
	public function eidtblog()
	{
		$id = $_GET['id'];
		$data = blog::where('id', $id)->get();
		return view('admin.edit-blog', compact('data'));
	}
	public function updateblog(Request $request)
	{
		$id = $request->input('pid');
		$slugdata = $request->input('url');
		$sluginlower = strtolower(htmlentities($slugdata));
		$slug = str_replace(' ', '-', $sluginlower);
		if($request->hasfile('thumbnail')){
			$thumbimg = time() . '.' . $request['thumbnail']->getClientOriginalExtension();
			base_path() . '\\public\\uploads\\blog';
			$request['thumbnail']->move(base_path() . '/public/uploads/blog', $thumbimg);
		}else{
			$thumbimg = $request->input('oldthumb');
		}
		$data = array(
			'url'         => $slug,
			'blogtitle'   => $request->input('blogtitle'),
			'blogdesc'    => $request->input('descrption'),
			'blogimg'     => $thumbimg,
			'alttag'      => $request->input('alttag'),
			'meta_title'  => $request->input('metatitle'),
			'metadesc'    => $request->input('metadesc'),
			'latestblog'  => $request->input('sidebarlimit'),
			'status'      => $request->input('status'),
			'updated_by'  => session('username') ?? session('useremail') ?? 'Admin',
		);
		$update = blog::where('id', $id)->update($data);
		if($update<0){
			echo "<script>alert('Warning! Something Went Wrong..');</script>";
			return redirect('admin-panel/view-blog')->with('createfail','Blog Created successfully!');
		}else{
			return redirect('admin-panel/view-blog')->with('createsuccess','Blog Created successfully!');
		}
	}
	//----Front End
	public function viewfrontblog($page = 0){
		$url = $_SERVER['REQUEST_URI'];
		$arr = explode('/', $url);
		$mainurl = $arr['1'];
		if(array_key_exists('2', $arr)){
			$suburl = $arr['2'];
		}elseif(array_key_exists('3', $arr)){
			$suburl = $arr['3'];
		}else{
			$suburl = '';
		}

		$mainmenu = navigation::where([['parent', '0'], ['status', '1'], ['menu_type', 'header']])->orderby('id', 'ASC')->get();
		$submenu = DB::table('navigations as n1') 
		->Join('navigations as n2','n1.id', '=', 'n2.parent')
		->where([['n1.menu_type','=','header'],['n1.status','=','1']])
		->get();
		$blogdata = blog::where('status','1')
		->orderBy('id','DESC')
		->paginate(9, array('*'), 'page', $page);
		return view('blog', compact('mainmenu', 'submenu', 'blogdata'));
	}
	public function viewblogdetail()
	{
		$url = $_SERVER['REQUEST_URI'];
		$arr = explode('/', $url);
		$mainurl = $arr['1'];
		if(array_key_exists('2', $arr)){
			$suburl = $arr['2'];
		}elseif(array_key_exists('3', $arr)){
			$suburl = $arr['3'];
		}else{
			$suburl = '';
		}
		//dd($suburl);
		$mainmenu = navigation::where([['parent', '0'], ['status', '1'], ['menu_type', 'header']])->orderby('id', 'ASC')->get();
		$submenu = DB::table('navigations as n1') 
		->Join('navigations as n2','n1.id', '=', 'n2.parent')
		->where([['n1.menu_type','=','header'],['n1.status','=','1']])
		->get();
		$blogdata= blog::where([['url', $suburl], ['status', '1']])->get();
		$resblog = $blogdata->toArray();
		$limit = $resblog[0]['latestblog'];
		$sidebardata = Blog::where('url', '!=', $suburl)
				   ->inRandomOrder() // Fetch data in random order
				   ->limit($limit)
				   ->get();
		return view('blog-detail', compact('mainmenu', 'submenu', 'blogdata','sidebardata'));
	}
}


