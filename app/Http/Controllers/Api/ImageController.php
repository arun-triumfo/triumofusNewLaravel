<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ImageController extends Controller
{
    public function serveImage($folder, $filename)
    {
        try {
            $path = public_path("{$folder}/{$filename}");
            
            if (!file_exists($path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Image not found: ' . $path
                ], 404);
            }

            $file = file_get_contents($path);
            $type = mime_content_type($path);

            return Response::make($file, 200, [
                'Content-Type' => $type,
                'Cache-Control' => 'public, max-age=31536000',
                'Access-Control-Allow-Origin' => '*',
                'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, OPTIONS',
                'Access-Control-Allow-Headers' => 'Content-Type, Authorization'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error serving image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function serveWebImage($filename)
    {
        // URL decode the filename to handle spaces and special characters
        $filename = urldecode($filename);
        return $this->serveImage('web/images', $filename);
    }

    public function servePortfolioImage($filename)
    {
        // URL decode the filename to handle spaces and special characters
        $filename = urldecode($filename);
        return $this->serveImage('uploads/portfolio', $filename);
    }

    public function serveUploadImage($folder, $filename)
    {
        // URL decode the filename to handle spaces and special characters
        $filename = urldecode($filename);
        return $this->serveImage("uploads/{$folder}", $filename);
    }
} 