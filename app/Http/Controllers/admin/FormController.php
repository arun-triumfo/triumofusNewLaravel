<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\PHPMailerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

use DB;
use App\Models\navigation;

class FormController extends Controller
{
	//
	protected $mailer;

	public function __construct(PHPMailerService $mailer)
	{
		$this->mailer = $mailer;
	}
	
	public function thankyou()
	{
		$pageurl = $_SERVER['REQUEST_URI'];
		$urlarray = explode('/', $pageurl);
		$suburl = $urlarray[1];
		$mainmenu = navigation::where([['parent', '0'], ['status', '1'], ['menu_type', 'header']])->orderby('id', 'ASC')->get();
		$submenu = DB::table('navigations as n1') 
		->Join('navigations as n2','n1.id', '=', 'n2.parent')
		->where([['n1.menu_type','=','header'],['n1.status','=','1']])
		->get();
		return view('thankyou', compact('mainmenu', 'submenu'));
	}
	public function saveboothdetailform(Request $request)
	{ 
		 // Honeypot check
		if ($request->input('honeypot') !== null) {
			return back()->with('error', 'Bot submissions are not allowed.');
		}
		
			$request->validate([
				'name' => 'required',
				'email' => 'required|email',
				'phone' => 'required',
				'country' => 'required',
				'eventname' => 'required',
				'eventcity' => 'required',
				'skucode' => 'required',
				'boothsize' => 'required',
				'information' => 'required',
				'pageurl' => 'required',
				'pageip' => 'required',
			]);
	
			$data = $request->all();
			$quotation = $request->input('quotation', null); // Set default null to avoid undefined error
		
		require base_path("vendor/autoload.php");
		$data = $request->input();
		$mail = new PHPMailer(true);
	   try {
			$mail->SMTPDebug = 0;
			//$mail->isSMTP();
			$mail->CharSet = 'UTF-8';
			$mail->Host = env('MAIL_HOST');             //  smtp host
			$mail->SMTPAuth = true;
			$mail->Username = env('MAIL_USERNAME');   //  sender username
			$mail->Password = env('MAIL_PASSWORD');       // sender password
			$mail->SMTPSecure = env('MAIL_ENCRYPTION');                  // encryption - ssl/tls
			$mail->Port = (int) env('MAIL_PORT');                          // port - 587/465
			$mail->setFrom(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));  // Sender
			$mail->addAddress(env('MAIL_TO_ADDRESS'));  // Recipient
			if(env('MAIL_BCC_ADDRESS_1')) {
				$mail->addBCC(env('MAIL_BCC_ADDRESS_1'));
			}
			if(env('MAIL_BCC_ADDRESS_2')) {
				$mail->addBCC(env('MAIL_BCC_ADDRESS_2'));
			}
			if($request->hasfile('uploadfile')){
				$totalFiles = count($_FILES['uploadfile']['tmp_name']);
				for ($i = 0; $i < $totalFiles; $i++) {
				   $name = $_FILES['uploadfile']['name'][$i];
				   $path = $_FILES['uploadfile']['tmp_name'][$i];
				   $mail->addattachment($path,$name);
				}
			}
			$mail->isHTML(true); // Set email content format to HTML
			$mail->Subject = 'Get Free 3D Design';
			$mail->Body    = view('getboothdetail-template', 
				[
					"name"        => $data['name'],
					"email"       => $data['email'],
					"phone"       => $data['phone'],
					"country"     => $data['country'],
					"eventname"   => $data['eventname'],
					"eventcity"   => $data['eventcity'],
					"skucode"     => $data['skucode'],
					"boothsize"   => $data['boothsize'],
					"quotation"   => $quotation ?? '',
					"information" => $data['information'],
					"url"         => $data['pageurl'],
					"ipadd"       => $data['pageip'],
				])->render();
				
			if (!$mail->send()) {
				dd($mail->ErrorInfo);
			} else {
				return redirect('thank-you')->with("success", "Email has been sent.");
			}
		} catch (Exception $e) {
			dd($e);
			return back()->with('error', 'Message could not be sent.');
		}
	}
	
}


