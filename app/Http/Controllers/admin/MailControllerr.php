<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class MailControllerr extends Controller
{
	private function configureMailer(PHPMailer $mail): void
	{
		$mail->SMTPDebug = 0;
		$mail->isSMTP();
		$mail->CharSet = 'UTF-8';
		$mail->Host = env('MAIL_HOST', 'smtpcorp.netcore.co.in');
		$mail->SMTPAuth = true;
		$mail->Username = env('MAIL_USERNAME', 'noreply@triumfo.de');
		$mail->Password = env('MAIL_PASSWORD', '@Xama3513#25$');
		$mail->SMTPSecure = env('MAIL_ENCRYPTION', 'tls');
		$mail->Port = (int) env('MAIL_PORT', 587);
		$mail->setFrom(env('MAIL_FROM_ADDRESS', 'enquiry@triumfo.us'), env('MAIL_FROM_NAME', 'Triumfo Inc.'));
		$mail->SMTPOptions = [
			'ssl' => [
				'verify_peer' => false,
				'verify_peer_name' => false,
				'allow_self_signed' => true,
			],
		];
	}

	public function save3ddesignform(Request $request)
	{ 
		if ($request->input('honeypot') !== null) {
			return back()->with('error', 'Bot submissions are not allowed.');
		}
		require base_path("vendor/autoload.php");
		$data = $request->input();
		$mail = new PHPMailer(true);
		try {
			$this->configureMailer($mail);
			$mail->addAddress('enquiry@triumfo.us');
			$mail->addBCC('enquiry1@triumfo.de');
			$mail->addBCC('leads.triumfo@gmail.com');
			$mail->addBCC('php@triumfo.de');
			if($request->hasfile('uploadfile')){
				$totalFiles = count($_FILES['uploadfile']['tmp_name']);
				for ($i = 0; $i < $totalFiles; $i++) {
				   $name = $_FILES['uploadfile']['name'][$i];
				   $path = $_FILES['uploadfile']['tmp_name'][$i];
				   $mail->addattachment($path,$name);
				}
			}
			$mail->isHTML(true);
			$mail->Subject = 'Get Free 3D Design';
			$mail->Body = view('getdesignfree-template', [
				"name" => $data['name'] ?? '',
				"email" => $data['email'] ?? '',
				"phone" => $data['phone'] ?? '',
				"country" => $data['country'] ?? '',
				"eventname" => $data['eventname'] ?? '',
				"eventcity" => $data['eventcity'] ?? '',
				"boothsize" => $data['boothsize'] ?? '',
				"Budget" => $data['Budget'] ?? '',
				"information" => $data['information'] ?? '',
				"url" => $data['pageurl'] ?? '',
				"ipadd" => $data['pageip'] ?? '',
			])->render();
			if (!$mail->send()) {
				throw new \RuntimeException($mail->ErrorInfo ?: 'Mail send failed');
			}
			return redirect('thank-you')->with('success', 'Email has been sent.');
		} catch (Exception $e) {
			throw $e;
		}
	}
	public function saveboothquotepopup(Request $request)
	{ 
		if ($request->input('honeypot') !== null) {
			return back()->with('error', 'Bot submissions are not allowed.');
		}
		require base_path("vendor/autoload.php");
		$data = $request->input();
		$mail = new PHPMailer(true);
		try {
			$this->configureMailer($mail);
			$mail->addAddress('enquiry@triumfo.us');
			$mail->addBCC('enquiry1@triumfo.de');
			$mail->addBCC('leads.triumfo@gmail.com');
			$mail->addBCC('php@triumfo.de');
			if($request->hasfile('uploadfile')){
				$totalFiles = count($_FILES['uploadfile']['tmp_name']);
				for ($i = 0; $i < $totalFiles; $i++) {
				   $name = $_FILES['uploadfile']['name'][$i];
				   $path = $_FILES['uploadfile']['tmp_name'][$i];
				   $mail->addattachment($path,$name);
				}
			}
			$mail->isHTML(true);
			$mail->Subject = 'Booth Quotation';
			$mail->Body = view('boothquote-template', [
				"eventname" => $data['eventname'] ?? '',
				"boothsize" => $data['boothsize'] ?? '',
				"name" => $data['name'] ?? '',
				"email" => $data['email'] ?? '',
				"phone" => $data['phone'] ?? '',
				"information" => $data['information'] ?? '',
				"url" => $data['pageurl'] ?? '',
				"full_number" => $data['full_number'] ?? '',
				"ipadd" => $data['pageip'] ?? '',
			])->render();
			if (!$mail->send()) {
				throw new \RuntimeException($mail->ErrorInfo ?: 'Mail send failed');
			}
			return redirect('thank-you')->with('success', 'Email has been sent.');
		} catch (Exception $e) {
			throw $e;
		}
	}
	public function saveschedulcall(Request $request)
	{
		if ($request->input('honeypot') !== null) {
			return back()->with('error', 'Bot submissions are not allowed.');
		}
		require base_path("vendor/autoload.php");
		$data = $request->input();
		$mail = new PHPMailer(true);
		try {
			$this->configureMailer($mail);
			$mail->addAddress('enquiry@triumfo.us');
			$mail->addBCC('enquiry1@triumfo.de');
			$mail->addBCC('leads.triumfo@gmail.com');
			$mail->addBCC('php@triumfo.de');
			$mail->isHTML(true);
			$mail->Subject = 'Schedule Call';
			$mail->Body = view('schedulecall-template', [
				"name" => $data['name'] ?? '',
				"email" => $data['email'] ?? '',
				"phone" => $data['phone'] ?? '',
				"call_time" => $data['call_time'] ?? '',
				"information" => $data['information'] ?? '',
				"url" => $data['pageurl'] ?? '',
				"ipadd" => $data['pageip'] ?? '',
			])->render();
			if (!$mail->send()) {
				throw new \RuntimeException($mail->ErrorInfo ?: 'Mail send failed');
			}
			return redirect('thank-you')->with('success', 'Email has been sent.');
		} catch (Exception $e) {
			throw $e;
		}
	}
	public function saveContactform(Request $request)
	{ 
		if ($request->input('honeypot') !== null) {
			return back()->with('error', 'Bot submissions are not allowed.');
		}
		require base_path("vendor/autoload.php");
		$data = $request->input();
		$mail = new PHPMailer(true);
		try {
			$this->configureMailer($mail);
			$mail->addAddress('enquiry@triumfo.us');
			$mail->addBCC('enquiry1@triumfo.de');
			$mail->addBCC('leads.triumfo@gmail.com');
			$mail->addBCC('php@triumfo.de');
			if($request->hasfile('uploadfile')){
				$totalFiles = count($_FILES['uploadfile']['tmp_name']);
				for ($i = 0; $i < $totalFiles; $i++) {
				   $name = $_FILES['uploadfile']['name'][$i];
				   $path = $_FILES['uploadfile']['tmp_name'][$i];
				   $mail->addattachment($path,$name);
				}
			}
			$mail->isHTML(true);
			$mail->Subject = 'Contact Us';
			$mail->Body = view('contactform-template', [
				"name" => $data['name'] ?? '',
				"email" => $data['email'] ?? '',
				"phone" => $data['phone'] ?? '',
				"country" => $data['country'] ?? '',
				"eventname" => $data['eventname'] ?? '',
				"cmpnyname" => $data['cmpnyname'] ?? '',
				"boothsize" => $data['boothsize'] ?? '',
				"information" => $data['information'] ?? '',
				"url" => $data['pageurl'] ?? '',
				"ipadd" => $data['pageip'] ?? '',
			])->render();
			if (!$mail->send()) {
				throw new \RuntimeException($mail->ErrorInfo ?: 'Mail send failed');
			}
			return redirect('thank-you')->with('success', 'Email has been sent.');
		} catch (Exception $e) {
			throw $e;
		}
	}
	public function saveblogform(Request $request)
	{ 
		if ($request->input('honeypot') !== null) {
			return back()->with('error', 'Bot submissions are not allowed.');
		}
		require base_path("vendor/autoload.php");
		$data = $request->input();
		$mail = new PHPMailer(true);
		try {
			$this->configureMailer($mail);
			$mail->addAddress('enquiry@triumfo.us');
			$mail->addBCC('enquiry1@triumfo.de');
			$mail->addBCC('leads.triumfo@gmail.com');
			$mail->addBCC('php@triumfo.de');
			if($request->hasfile('uploadfile')){
				$totalFiles = count($_FILES['uploadfile']['tmp_name']);
				for ($i = 0; $i < $totalFiles; $i++) {
				   $name = $_FILES['uploadfile']['name'][$i];
				   $path = $_FILES['uploadfile']['tmp_name'][$i];
				   $mail->addattachment($path,$name);
				}
			}
			$mail->isHTML(true);
			$mail->Subject = 'Blog Quotation';
			$mail->Body = view('blogform-template', [
				"name" => $data['name'] ?? '',
				"email" => $data['email'] ?? '',
				"phone" => $data['phone'] ?? '',
				"country" => $data['country'] ?? '',
				"boothsize" => $data['boothsize'] ?? '',
				"information" => $data['information'] ?? '',
				"url" => $data['pageurl'] ?? '',
				"ipadd" => $data['pageip'] ?? '',
			])->render();
			if (!$mail->send()) {
				throw new \RuntimeException($mail->ErrorInfo ?: 'Mail send failed');
			}
			return redirect('thank-you')->with('success', 'Email has been sent.');
		} catch (Exception $e) {
			throw $e;
		}
	}
}


