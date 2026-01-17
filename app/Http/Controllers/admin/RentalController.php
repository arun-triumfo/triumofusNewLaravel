<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\navigation;
use App\Models\rentalexhibition;
use App\Models\rentalimage;
use Illuminate\Support\Str;

class RentalController extends Controller
{
	//
	public function index()
	{
		if (empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			$boothSizeFilter = request()->get('booth_size');
			$search = request()->get('search');
			$rentalsQuery = rentalexhibition::select('id','skucode','boothsize','url','thumbnail','alttag','title','description','status','click_count');
			if ($search) {
				$rentalsQuery->where(function($q) use ($search){
					$q->where('skucode','like','%'.$search.'%')
						->orWhere('boothsize','like','%'.$search.'%')
						->orWhere('url','like','%'.$search.'%');
				});
			}
			if ($boothSizeFilter) {
				$rentalsQuery->where('boothsize', $boothSizeFilter);
			}
			$data = $rentalsQuery->orderBy('skucode','ASC')->get();

			$designPaths = $data->map(function($item){
				$slug = trim(strtolower($item->url));
				$boothSlug = trim(strtolower($item->boothsize));
				$key = '/'.$boothSlug.'-trade-show-booth/'.$slug;
				return [
					'key' => $key,
					'slug' => $slug,
					'booth' => $boothSlug,
				];
			})->unique('key');

			$leadCountsBySlug = [];
			if ($designPaths->isNotEmpty()) {
				$leadTotals = DB::table('leads')
					->select(DB::raw('LOWER(pageurl) as pageurl'), DB::raw('COUNT(*) as total'))
					->whereNotNull('pageurl')
					->groupBy(DB::raw('LOWER(pageurl)'))
					->get();

				foreach ($designPaths as $entry) {
					$leadCountsBySlug[$entry['key']] = $leadTotals
						->filter(function($lead) use ($entry) {
							return Str::contains($lead->pageurl, $entry['key']);
						})
						->sum('total');
				}
			}

			$statisticsQuery = DB::table('rentalexhibitions')
				->select('id','skucode','boothsize','url','thumbnail','click_count','status')
				->where('status','1');
			if ($boothSizeFilter) {
				$statisticsQuery->where('boothsize', $boothSizeFilter);
			}
			$statistics = $statisticsQuery->orderBy('click_count','DESC')->orderBy('skucode','ASC')->get();

			$totalClicks = DB::table('rentalexhibitions')->where('status','1')->sum('click_count');
			$boothSizes = DB::table('rentalexhibitions')
				->select('boothsize')
				->where('status','1')
				->distinct()
				->orderBy('boothsize','ASC')
				->pluck('boothsize');

			return view('admin.view-rentalexhibition', [
				'data' => $data,
				'statistics' => $statistics,
				'totalClicks' => $totalClicks,
				'boothSizes' => $boothSizes,
				'boothSizeFilter' => $boothSizeFilter,
				'search' => $search,
				'leadCounts' => $leadCountsBySlug,
			]);
		}
	}
	public function createRentalexhibition()
	{
	   if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			$pagenav = DB::table('navigations')
			->select('id','p_name','p_slug')
			->where([['status', '1'], ['parent','2']])
			->get();
			$boothsize = DB::table('boothsizes')
			->select('boothsize')
			->where('status', '1')
			->get();
			return view('admin.create-rentalexhibition', compact('pagenav','boothsize'));
		} 
	}
	public function insertRentalexhibition(Request $request)
	{
		$slugdata = $request->input('skucode');
		$sluginlower = strtolower(htmlentities($slugdata));
		$slug = str_replace(' ', '-', $sluginlower);
		if($request->hasfile('thumbnail')){
			$thumbimg = time() . '.' . $request['thumbnail']->getClientOriginalExtension();
			base_path() . '\\public\\uploads\\rentalexhibition';
			$request['thumbnail']->move(base_path() . '/public/uploads/rentalexhibition', $thumbimg);
		}else{
			$thumbimg ='';
		}
		$data = array(
			'skucode'       => $slugdata,
			'navid'         => $request->input('pagetodisplay'),
			'url'           => $slugdata,
			'boothsize'     => $request->input('boothsize'),
			'boothtype'     => $request->input('boothtype'),
			'thumbnail'     => $thumbimg,
			'alttag'        => $request->input('alttag'),
			'title'         => $request->input('title'),
			'description'   => $request->input('description'),
			'metatitle'     => $request->input('metatitle'),
			'metadesc'      => $request->input('metadesc'),
			'createdby'     => session('username'),
			'status'        =>  '1',
		);
		$insert = rentalexhibition::insert($data);
		if($insert>0){
			$rentlnavid = DB::getPdo()->lastInsertId();
			if ($request->hasFile('uploadmore')) {
				$allowedfileExtension = ['webp' , 'jpg'];
				$files = $request->file('uploadmore');
				foreach ($files as $key => $file) {
					$filename = time() . '-' . $file->getClientOriginalName();
					$extension = $file->getClientOriginalExtension();
					$check = in_array($extension, $allowedfileExtension);
					if ($check) { 
							$file->move(base_path() . '/public/uploads/multiexhibitrental', $filename); 
							$img = new rentalimage;
							$img->rentalid = $rentlnavid;
							$img->rentalimg = $filename;
							$img->save();
					}else{
						echo "<script>alert('Warning! Sorry Only Upload Webp');</script>";
						return redirect('create-rentalexhibition')->with('error', 'Only webp file extension allowed');
					}
				}
			}
			return redirect('admin-panel/view-rentalexhibition')->with('createsuccess','Rental Exhibition Created successfully!');
		}
	}
	public function editRentalexhibition()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			$id = $_GET['id'];
			$pagenav = DB::table('navigations')
			->select('id','p_name','p_slug')
			->where([['status', '1'], ['parent','2']])
			->get();
			$boothsize = DB::table('boothsizes')
			->select('boothsize')
			->where('status', '1')
			->get();
			$rentaldata = rentalexhibition::where('id', $id)->get();
			return view('admin.edit-rentalexhibition', compact('rentaldata','pagenav','boothsize'));
		} 
	}
	public function deleteMultipleimage()
	{
		$id = $_GET['id'];
		$imgid = $_GET['imgid'];
		$mainid = $_GET['mainid'];
		$path = base_path() . '/public/uploads/multiexhibitrental/'.$imgid;
		if(!empty($imgid)){
			if(file_exists($path))
			{
				unlink($path);
			}
		}
		$delete = rentalimage::where('id', $id)->delete();
		if($delete > 0)
		{
			return redirect('admin-panel/edit-rentalexhibition?id='.$mainid)->with('deltesuccess','Item Deleted successfully!');
		}
	}
	public function updateRentalexhibition(Request $request)
	{
		$id = $request->input('pid');
		$slugdata = $request->input('skucode');
		$sluginlower = strtolower(htmlentities($slugdata));
		$slug = str_replace(' ', '-', $sluginlower);
		if($request->hasfile('thumbnail')){
			$thumbimg = time() . '.' . $request['thumbnail']->getClientOriginalExtension();
			base_path() . '\\public\\uploads\\rentalexhibition';
			$request['thumbnail']->move(base_path() . '/public/uploads/rentalexhibition', $thumbimg);
		}else{
			$thumbimg = $request->input('oldthumb');
		}
		$data = array(
			'skucode'       => $slugdata,
			'navid'         => $request->input('pagetodisplay'),
			'url'           => $slugdata,
			'boothsize'     => $request->input('boothsize'),
			'boothtype'     => $request->input('boothtype'),
			'thumbnail'     => $thumbimg,
			'alttag'        => $request->input('alttag'),
			'title'         => $request->input('title'),
			'description'   => $request->input('description'),
			'metatitle'     => $request->input('metatitle'),
			'metadesc'      => $request->input('metadesc'),
			'createdby'     => session('username'),
			'status'        =>  '1',
		);
		$update = rentalexhibition::where('id', $id)->update($data);
		if($update>0){
			if(!empty($request->hasFile('uploadmore'))){
				if ($request->hasFile('uploadmore')) {
					$allowedfileExtension = ['webp' , 'jpg'];
					$files = $request->file('uploadmore');
					foreach ($files as $key => $file) {
						$filename = time() . '-' . $file->getClientOriginalName();
						$extension = $file->getClientOriginalExtension();
						$check = in_array($extension, $allowedfileExtension);
						if ($check) { 
								$file->move(base_path() . '/public/uploads/multiexhibitrental', $filename); 
								$img = new rentalimage;
								$img->rentalid = $id;
								$img->rentalimg = $filename;
								$img->save();
						}else{
							echo "<script>alert('Warning! Sorry Only Upload Webp');</script>";
							return redirect('view-rentalexhibition')->with('error', 'Only webp file extension allowed');
						}
					}
				}
			}
			return redirect('admin-panel/view-rentalexhibition')->with('createsuccess','Rental Exhibition Created successfully!');
		}
	}
	public function deleteRentalexhibitions()
	{
		$id = $_GET['id'];
		$deleterental = rentalexhibition::where('id', $id)->delete();
		$deleterentalfeature = rentalfeature::where('rentalid', $id)->delete();
		$deleterentalinclude = rentalinclude::where('rentalid', $id)->delete();
		$deleterentalprice = pricetable::where('rentalid', $id)->delete();
		$deleterentalimg = rentalimage::where('rentalid', $id)->delete();
		if(!$deleterental || !$deleterentalfeature || !$deleterentalinclude || !$deleterentalprice || !$deleterentalimg){
			echo "<script>alert('OOps.. Something went wrong.');</script>";
			return redirect('admin-panel/view-rentalexhibition')->with('createsuccess','Rental Exhibition Created successfully!');
		}else{
			return redirect('admin-panel/view-rentalexhibition')->with('createsuccess','Rental Exhibition Created successfully!');
		}
	}
	public function viewboothsizepage()
	{
		$boothurl = $_SERVER['REQUEST_URI'];
		$urlarray = explode('/', $boothurl);
		$suburl = $urlarray[1];
		$boothsize = explode('-',$suburl);
		$boothurlslug = $boothsize[0];
		$mainmenu = navigation::where([['parent', '0'], ['status', '1'], ['menu_type', 'header']])->orderby('id', 'ASC')->get();
		$submenu = DB::table('navigations as n1') 
		->Join('navigations as n2','n1.id', '=', 'n2.parent')
		->where([['n1.menu_type','=','header'],['n1.status','=','1']])
		->get();
		$rentaldata = DB::table('rentalexhibitions')
		->select('rentalexhibitions.skucode','rentalexhibitions.navid','rentalexhibitions.boothsize','rentalexhibitions.url','rentalexhibitions.thumbnail','rentalexhibitions.alttag','navigations.p_slug','navigations.id as mainnavid')
		->leftJoin('navigations', 'navigations.id', '=', 'rentalexhibitions.navid')
		->where([['rentalexhibitions.boothsize',  $boothurlslug], ['rentalexhibitions.status', '1']])
		->orderBy('rentalexhibitions.skucode', 'DESC')
		->get();
		$pagedata = navigation::where('p_slug', $suburl)->get();
		
		return view('rentalboothpage', compact('mainmenu', 'submenu','rentaldata','pagedata','boothurlslug','suburl'));
	}
	public function viewboothdetail()
	{
		$boothurl = $_SERVER['REQUEST_URI'];
		$urlarray = explode('/', $boothurl);
		$mainurl = $urlarray[1];
		$boothsizearray = explode('-', $mainurl);
		$suburl = $urlarray[2];
		$mainmenu = navigation::where([['parent', '0'], ['status', '1'], ['menu_type', 'header']])->orderby('id', 'ASC')->get();
		$submenu = DB::table('navigations as n1') 
		->Join('navigations as n2','n1.id', '=', 'n2.parent')
		->where([['n1.menu_type','=','header'],['n1.status','=','1']])
		->get();
		$boothdetaildata = rentalexhibition::where([['url', $suburl], ['boothsize', $boothsizearray[0]]])->get();
		$boothres = $boothdetaildata->toArray();
		if($boothres){
			$boothsize = $boothres[0]['boothsize'];
		}else{
		  $boothsize = '';  
		}
		$relatedbooth = rentalexhibition::where([['boothsize', $boothsize], ['status', '1']])->get();
		if($boothsize > 0){
			return view('boothdetail', compact('mainmenu', 'submenu', 'boothdetaildata','relatedbooth','mainurl'));
		}else{
			return view('404', compact('mainmenu', 'submenu'));
		}
	}
	public function searchboothsizes(Request $request)
	{
		$boothsizedata = $request->input('datasearch');
		$output = '';
		$searchdata =  DB::table('rentalexhibitions')
			->select('rentalexhibitions.id','rentalexhibitions.skucode', 'rentalexhibitions.url','rentalexhibitions.boothsize', 'rentalexhibitions.thumbnail', 'rentalexhibitions.alttag')
			->where([['rentalexhibitions.boothsize', $boothsizedata]])
			->get();
		$searchresult = $searchdata->toArray();
		if(!empty($searchresult)){
			foreach($searchdata as  $row){
			  $output .='<div class="col-md-4">';
				  $output .='<div class="item-list">';
					  $output .='<a href="'.url("/").'/'.$row->boothsize.'-trade-show-booth/'.$row->url.'/"><img src='.url("uploads/rentalexhibition").'/'.$row->thumbnail.' class="img-fluid" width="350" height="350" loading="lazy" alt=""></a>';
					  $output .='<div class="product-details">';
						  $output .='<a href="'.url("/").'/'.$row->boothsize.'-trade-show-booth/'.$row->url.'/">'.$row->skucode.'</a>';
						  $output .='<a href="'.url("/").'/'.$row->boothsize.'-trade-show-booth/'.$row->url.'/#quoterequest">CONTACT US</a>';
					  $output .='</div>'; 
				  $output .='</div>';   
			  $output .='</div>';  
			} 
			return Response($output);  
		}else{
			$noresult = '<div class="noresult">
			<div class="caption"><span>Opps!</span> The Trade Show you are looking for is unavailable right now. <br>Kindly come back later.</div>
			<div class="getquoteebg"><a href="'.url("/").'/trade-show-booth-rental/">View Other Booth Sizes</a></div>
			 </div>';
			return Response($noresult);
		}
	}

	/**
	 * View click statistics for booth designs
	 */
	public function viewClickStatistics()
	{
		if (empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			$query = [];
			if ($boothSize = request()->get('booth_size')) {
				$query['booth_size'] = $boothSize;
			}
			if ($search = request()->get('search')) {
				$query['search'] = $search;
			}
			$url = 'admin-panel/view-rentalexhibition';
			if (!empty($query)) {
				$url .= '?' . http_build_query($query);
			}
			return redirect($url);
		}
	}
}


