<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\admin\MailControllerr;
use App\Models\Lead;
use Illuminate\Support\Facades\Log;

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
                Log::info('quotation mock send (MAIL_DISABLE_SEND)', ['data' => $request->all()]);
                return $this->corsJson(['success' => true, 'mock' => true]);
            }

            $data = $request->all();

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
                Log::error('Failed to save lead (API quotation): ' . $e->getMessage(), ['data' => $data]);
            }

            unset($data['honeypot']);

            app()->terminating(function () use ($data) {
                try {
                    $mail = app(MailControllerr::class);
                    $mailRequest = Request::create('/', 'POST', $data);
                    $mail->saveboothquotepopup($mailRequest, true);
                } catch (\Throwable $e) {
                    Log::error('Async quotation mail failed: ' . $e->getMessage(), ['data' => $data]);
                }
            });

            return $this->corsJson(['success' => true, 'queued' => true]);
        } catch (\Throwable $e) {
            Log::error('quotation form error', ['exception' => $e]);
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
