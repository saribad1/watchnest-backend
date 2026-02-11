<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EmotionController extends Controller
{
    public function detect(Request $request)
    {
        // 1️⃣ Validate image exists
        if (!$request->hasFile('image')) {
            return response()->json([
                'error' => 'Image file is required'
            ], 400);
        }

        $image = $request->file('image');

        // 2️⃣ Forward image to ML (FastAPI)
        $response = Http::asMultipart()
            ->attach(
                'image', // ⚠️ MUST be "image" (FastAPI expects this)
                fopen($image->getRealPath(), 'r'),
                $image->getClientOriginalName()
            )
            ->post('http://127.0.0.1:8000/api/detect-emotion');

        // 3️⃣ Handle ML failure
        if ($response->failed()) {
            return response()->json([
                'error' => 'Emotion service failed',
                'details' => $response->body()
            ], 500);
        }

        // 4️⃣ Return ML response directly
        return $response->json();
    }
}