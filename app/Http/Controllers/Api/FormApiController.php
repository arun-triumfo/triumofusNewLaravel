<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\admin\MailControllerr;

class FormApiController extends Controller
{
    private function corsJson(array $payload, int $status = 200)
    {
        return response()->json($payload, $status)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'POST, OPTIONS')
            ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization');
    }

    public function contact(Request $request)
    {
        try {
            if (env('MAIL_DISABLE_SEND', false)) {
                \Log::info('contact mock send (MAIL_DISABLE_SEND)', ['data' => $request->all()]);
                return $this->corsJson(['success' => true, 'mock' => true]);
            }
            // Reuse existing controller to build and send
            $mail = new MailControllerr();
            // MailControllerr returns redirect; we call underlying logic by simulating request
            $response = $mail->saveContactform($request);
            return $this->corsJson(['success' => true]);
        } catch (\Throwable $e) {
            return $this->corsJson(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function quotation(Request $request)
    {
        try {
            if (env('MAIL_DISABLE_SEND', false)) {
                \Log::info('quotation mock send (MAIL_DISABLE_SEND)', ['data' => $request->all()]);
                return $this->corsJson(['success' => true, 'mock' => true]);
            }
            $mail = new MailControllerr();
            $response = $mail->saveboothquotepopup($request);
            return $this->corsJson(['success' => true]);
        } catch (\Throwable $e) {
            return $this->corsJson(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function design(Request $request)
    {
        try {
            if (env('MAIL_DISABLE_SEND', false)) {
                \Log::info('design mock send (MAIL_DISABLE_SEND)', ['data' => $request->all()]);
                return $this->corsJson(['success' => true, 'mock' => true]);
            }
            $mail = new MailControllerr();
            $response = $mail->save3ddesignform($request);
            return $this->corsJson(['success' => true]);
        } catch (\Throwable $e) {
            return $this->corsJson(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function scheduleCall(Request $request)
    {
        try {
            if (env('MAIL_DISABLE_SEND', false)) {
                \Log::info('schedule-call mock send (MAIL_DISABLE_SEND)', ['data' => $request->all()]);
                return $this->corsJson(['success' => true, 'mock' => true]);
            }
            $mail = new MailControllerr();
            $response = $mail->saveschedulcall($request);
            return $this->corsJson(['success' => true]);
        } catch (\Throwable $e) {
            return $this->corsJson(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function blog(Request $request)
    {
        try {
            if (env('MAIL_DISABLE_SEND', false)) {
                \Log::info('blog mock send (MAIL_DISABLE_SEND)', ['data' => $request->all()]);
                return $this->corsJson(['success' => true, 'mock' => true]);
            }
            $mail = new MailControllerr();
            $response = $mail->saveblogform($request);
            return $this->corsJson(['success' => true]);
        } catch (\Throwable $e) {
            return $this->corsJson(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
