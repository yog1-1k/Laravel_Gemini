<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    protected $baseUrl = 'https://generativelanguage.googleapis.com/v1/models';
    protected $model = 'gemini-2.5-flash'; // model terbaru yang tersedia di API kamu
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    public function generateText($prompt)
    {
        $url = "{$this->baseUrl}/{$this->model}:generateContent?key={$this->apiKey}";

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($url, [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ]
        ]);

        $data = $response->json();

        // Uncomment ini kalau ingin lihat struktur response mentah
        // dd($data);

        if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            return $data['candidates'][0]['content']['parts'][0]['text'];
        }

        if (isset($data['error']['message'])) {
            return 'Error from Gemini: ' . $data['error']['message'];
        }

        return 'No response from Gemini.';
    }
}
