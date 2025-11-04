<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Session\Store;
use App\Models\Usermaster;

class LoginController extends Controller
{
	//
	public function index()
	{
		return view('admin.login');
	}
	public function registeruser()
	{
		return view('');
	}
	public function userlogin(Request $request)
	{
		//Session::flush();
		$request->validate(
			[ 'loginemail'    => 'required|string|email',
			  'loginpassword' => 'required|string'
			]
		);
		$data = Usermaster::where([[ 'email',$request->loginemail ],[ 'status','1' ]])->get();
		$result = $data->toArray();
		
		if(!empty($result[0])){
			$remember_me = $request->has('remember') ? true : false;
			$resultemail = $result[0]['email'];
			$resultpass = $result[0]['password'];
			if($resultemail == $request->loginemail && $resultpass == $request->loginpassword){
				Session::put('useremail', $result[0]['email']);
				Session::put('username', $result[0]['name']);
				
				if(!empty($remember_me)) {
				  setcookie ("EmailId", $resultemail, time()+ (10 * 365 * 24 * 60 * 60));  
				  setcookie ("loginPass", $resultpass,  time()+ (10 * 365 * 24 * 60 * 60));
				} else {
				  setcookie ("EmailId",""); 
				  setcookie ("loginPass","");
				}
				return redirect('admin-panel/dashboard');
			}else{
				return redirect('admin-panel')->with('errorlogin', 'Something went Wrongs !!.. Please check Username and Password again.');
			}
		}else{
			return redirect('admin-panel')->with('errorloginvalidation', 'Oops !!.. Please Enter Valid Email or Password.');
		}
	}
	public function viewdashboard()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			return view('admin.dashboard');
		} 
	}
	public function userlogout()
	{
	  session()->forget('useremail');
	  Auth::logout();
	  return redirect('admin-panel');
	}
}


