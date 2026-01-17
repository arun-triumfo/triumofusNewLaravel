<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use App\Models\Lead;

class MailControllerr extends Controller
{
	private function configureMailer(PHPMailer $mail): void
	{
		$mail->SMTPDebug = 0;
		$mail->isSMTP();
		$mail->CharSet = 'UTF-8';
		$mail->Host = env('MAIL_HOST');
		$mail->SMTPAuth = true;
		$mail->Username = env('MAIL_USERNAME');
		$mail->Password = env('MAIL_PASSWORD');
		$mail->SMTPSecure = env('MAIL_ENCRYPTION');
		$mail->Port = (int) env('MAIL_PORT');
		$mail->setFrom(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
		$mail->SMTPOptions = [
			'ssl' => [
				'verify_peer' => false,
				'verify_peer_name' => false,
				'allow_self_signed' => true,
			],
		];
	}

	protected function sendBoothQuoteEmail(array $data, ?Request $request = null)
	{
		$mail = new PHPMailer(true);
		$this->configureMailer($mail);
		$mail->addAddress(env('MAIL_TO_ADDRESS'));
		if(env('MAIL_BCC_ADDRESS_1')) {
			$mail->addBCC(env('MAIL_BCC_ADDRESS_1'));
		}
		if(env('MAIL_BCC_ADDRESS_2')) {
			$mail->addBCC(env('MAIL_BCC_ADDRESS_2'));
		}
		if(env('MAIL_BCC_ADDRESS_3')) {
			$mail->addBCC(env('MAIL_BCC_ADDRESS_3'));
		}

		if ($request && $request->hasfile('uploadfile')) {
			$totalFiles = count($_FILES['uploadfile']['tmp_name']);
			for ($i = 0; $i < $totalFiles; $i++) {
				$name = $_FILES['uploadfile']['name'][$i];
				$path = $_FILES['uploadfile']['tmp_name'][$i];
				$mail->addattachment($path, $name);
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

		if ($mail->send()) {
			return true;
		}

		\Log::warning('Email send failed for booth_quote form: ' . $mail->ErrorInfo);
		return false;
	}

	public function save3ddesignform(Request $request)
	{ 
		if ($request->input('honeypot') !== null) {
			return back()->with('error', 'Bot submissions are not allowed.');
		}
		require base_path("vendor/autoload.php");
		$data = $request->input();
		
		// Save lead to database FIRST (before email attempt)
		try {
			Lead::create([
				'form_type' => '3d_design',
				'name' => $data['name'] ?? null,
				'email' => $data['email'] ?? null,
				'phone' => $data['phone'] ?? null,
				'country' => $data['country'] ?? null,
				'eventname' => $data['eventname'] ?? null,
				'eventcity' => $data['eventcity'] ?? null,
				'boothsize' => $data['boothsize'] ?? null,
				'budget' => $data['Budget'] ?? null,
				'information' => $data['information'] ?? null,
				'pageurl' => $data['pageurl'] ?? null,
				'ipadd' => $data['pageip'] ?? null,
			]);
		} catch (\Exception $e) {
			\Log::error('Failed to save lead: ' . $e->getMessage());
			return redirect('thank-you')->with('error', 'Form submitted but there was an error saving. Please contact support.');
		}
		
		// Try to send email (but don't fail if it doesn't work)
		$mailSent = false;
		if (!env('MAIL_DISABLE_SEND', false)) {
			try {
				$mail = new PHPMailer(true);
				$this->configureMailer($mail);
				$mail->addAddress(env('MAIL_TO_ADDRESS'));
				if(env('MAIL_BCC_ADDRESS_1')) $mail->addBCC(env('MAIL_BCC_ADDRESS_1'));
				if(env('MAIL_BCC_ADDRESS_2')) $mail->addBCC(env('MAIL_BCC_ADDRESS_2'));
				if(env('MAIL_BCC_ADDRESS_3')) $mail->addBCC(env('MAIL_BCC_ADDRESS_3'));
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
				
				if ($mail->send()) {
					$mailSent = true;
				} else {
					\Log::warning('Email send failed for 3d_design form: ' . $mail->ErrorInfo);
				}
			} catch (\Exception $e) {
				\Log::warning('Email exception for 3d_design form: ' . $e->getMessage());
			}
		}
		
		return redirect('thank-you')->with('success', $mailSent ? 'Email has been sent.' : 'Thank you! Your form has been submitted successfully.');
	}
	public function saveboothquotepopup(Request $request, bool $skipLead = false)
	{ 
		if ($request->input('honeypot') !== null) {
			return $skipLead ? false : back()->with('error', 'Bot submissions are not allowed.');
		}
		require base_path("vendor/autoload.php");
		$data = $request->input();
		
		// Save lead to database FIRST (before email attempt)
		if (!$skipLead) {
			try {
				Lead::create([
					'form_type' => 'booth_quote',
					'name' => $data['name'] ?? null,
					'email' => $data['email'] ?? null,
					'phone' => $data['phone'] ?? null,
					'eventname' => $data['eventname'] ?? null,
					'boothsize' => $data['boothsize'] ?? null,
					'information' => $data['information'] ?? null,
					'pageurl' => $data['pageurl'] ?? null,
					'full_number' => $data['full_number'] ?? null,
					'ipadd' => $data['pageip'] ?? null,
				]);
			} catch (\Exception $e) {
				\Log::error('Failed to save lead: ' . $e->getMessage());
				if ($skipLead) {
					return false;
				}
				return redirect('thank-you')->with('error', 'Form submitted but there was an error saving. Please contact support.');
			}
		}
		
		// Try to send email (but don't fail if it doesn't work)
		$mailSent = false;
		if (!env('MAIL_DISABLE_SEND', false)) {
			try {
				$mailSent = $this->sendBoothQuoteEmail($data, $request);
			} catch (\Exception $e) {
				\Log::warning('Email exception for booth_quote form: ' . $e->getMessage());
			}
		}

		if ($skipLead) {
			return $mailSent;
		}

		return redirect('thank-you')->with('success', $mailSent ? 'Email has been sent.' : 'Thank you! Your form has been submitted successfully.');
	}
	public function saveschedulcall(Request $request)
	{
		if ($request->input('honeypot') !== null) {
			return back()->with('error', 'Bot submissions are not allowed.');
		}
		require base_path("vendor/autoload.php");
		$data = $request->input();
		
		// Save lead to database FIRST (before email attempt)
		try {
			Lead::create([
				'form_type' => 'schedule_call',
				'name' => $data['name'] ?? null,
				'email' => $data['email'] ?? null,
				'phone' => $data['phone'] ?? null,
				'call_time' => $data['call_time'] ?? null,
				'information' => $data['information'] ?? null,
				'pageurl' => $data['pageurl'] ?? null,
				'ipadd' => $data['pageip'] ?? null,
			]);
		} catch (\Exception $e) {
			\Log::error('Failed to save lead: ' . $e->getMessage());
			return redirect('thank-you')->with('error', 'Form submitted but there was an error saving. Please contact support.');
		}
		
		// Try to send email (but don't fail if it doesn't work)
		$mailSent = false;
		if (!env('MAIL_DISABLE_SEND', false)) {
			try {
				$mail = new PHPMailer(true);
				$this->configureMailer($mail);
				$mail->addAddress(env('MAIL_TO_ADDRESS'));
				if(env('MAIL_BCC_ADDRESS_1')) $mail->addBCC(env('MAIL_BCC_ADDRESS_1'));
				if(env('MAIL_BCC_ADDRESS_2')) $mail->addBCC(env('MAIL_BCC_ADDRESS_2'));
				if(env('MAIL_BCC_ADDRESS_3')) $mail->addBCC(env('MAIL_BCC_ADDRESS_3'));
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
				
				if ($mail->send()) {
					$mailSent = true;
				} else {
					\Log::warning('Email send failed for schedule_call form: ' . $mail->ErrorInfo);
				}
			} catch (\Exception $e) {
				\Log::warning('Email exception for schedule_call form: ' . $e->getMessage());
			}
		}
		
		return redirect('thank-you')->with('success', $mailSent ? 'Email has been sent.' : 'Thank you! Your form has been submitted successfully.');
	}
	public function saveContactform(Request $request)
	{ 
		if ($request->input('honeypot') !== null) {
			return back()->with('error', 'Bot submissions are not allowed.');
		}
		require base_path("vendor/autoload.php");
		$data = $request->input();
		
		// Save lead to database FIRST (before email attempt)
		try {
			Lead::create([
				'form_type' => 'contact',
				'name' => $data['name'] ?? null,
				'email' => $data['email'] ?? null,
				'phone' => $data['phone'] ?? null,
				'country' => $data['country'] ?? null,
				'eventname' => $data['eventname'] ?? null,
				'cmpnyname' => $data['cmpnyname'] ?? null,
				'boothsize' => $data['boothsize'] ?? null,
				'information' => $data['information'] ?? null,
				'pageurl' => $data['pageurl'] ?? null,
				'ipadd' => $data['pageip'] ?? null,
			]);
		} catch (\Exception $e) {
			\Log::error('Failed to save lead: ' . $e->getMessage());
			return redirect('thank-you')->with('error', 'Form submitted but there was an error saving. Please contact support.');
		}
		
		// Try to send email (but don't fail if it doesn't work)
		$mailSent = false;
		if (!env('MAIL_DISABLE_SEND', false)) {
			try {
				$mail = new PHPMailer(true);
				$this->configureMailer($mail);
				$mail->addAddress(env('MAIL_TO_ADDRESS'));
				if(env('MAIL_BCC_ADDRESS_1')) $mail->addBCC(env('MAIL_BCC_ADDRESS_1'));
				if(env('MAIL_BCC_ADDRESS_2')) $mail->addBCC(env('MAIL_BCC_ADDRESS_2'));
				if(env('MAIL_BCC_ADDRESS_3')) $mail->addBCC(env('MAIL_BCC_ADDRESS_3'));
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
				
				if ($mail->send()) {
					$mailSent = true;
				} else {
					\Log::warning('Email send failed for contact form: ' . $mail->ErrorInfo);
				}
			} catch (\Exception $e) {
				\Log::warning('Email exception for contact form: ' . $e->getMessage());
			}
		}
		
		return redirect('thank-you')->with('success', $mailSent ? 'Email has been sent.' : 'Thank you! Your form has been submitted successfully.');
	}
	public function saveblogform(Request $request)
	{ 
		if ($request->input('honeypot') !== null) {
			return back()->with('error', 'Bot submissions are not allowed.');
		}
		require base_path("vendor/autoload.php");
		$data = $request->input();
		
		// Save lead to database FIRST (before email attempt)
		try {
			Lead::create([
				'form_type' => 'blog_quote',
				'name' => $data['name'] ?? null,
				'email' => $data['email'] ?? null,
				'phone' => $data['phone'] ?? null,
				'country' => $data['country'] ?? null,
				'boothsize' => $data['boothsize'] ?? null,
				'information' => $data['information'] ?? null,
				'pageurl' => $data['pageurl'] ?? null,
				'ipadd' => $data['pageip'] ?? null,
			]);
		} catch (\Exception $e) {
			\Log::error('Failed to save lead: ' . $e->getMessage());
			return redirect('thank-you')->with('error', 'Form submitted but there was an error saving. Please contact support.');
		}
		
		// Try to send email (but don't fail if it doesn't work)
		$mailSent = false;
		if (!env('MAIL_DISABLE_SEND', false)) {
			try {
				$mail = new PHPMailer(true);
				$this->configureMailer($mail);
				$mail->addAddress(env('MAIL_TO_ADDRESS'));
				if(env('MAIL_BCC_ADDRESS_1')) $mail->addBCC(env('MAIL_BCC_ADDRESS_1'));
				if(env('MAIL_BCC_ADDRESS_2')) $mail->addBCC(env('MAIL_BCC_ADDRESS_2'));
				if(env('MAIL_BCC_ADDRESS_3')) $mail->addBCC(env('MAIL_BCC_ADDRESS_3'));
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
				
				if ($mail->send()) {
					$mailSent = true;
				} else {
					\Log::warning('Email send failed for blog_quote form: ' . $mail->ErrorInfo);
				}
			} catch (\Exception $e) {
				\Log::warning('Email exception for blog_quote form: ' . $e->getMessage());
			}
		}
		
		return redirect('thank-you')->with('success', $mailSent ? 'Email has been sent.' : 'Thank you! Your form has been submitted successfully.');
	}
}


