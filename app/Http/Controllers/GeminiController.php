<?php

namespace App\Http\Controllers;

use App\Services\GeminiService;
use Illuminate\Http\Request;

class GeminiController extends Controller
{
    public function ask(Request $request, GeminiService $gemini)
    {
        $response = null;

        if ($request->isMethod('post')) {
            $prompt = $request->input('prompt');
            $response = $gemini->generateText($prompt);
        }

        return view('result', compact('response'));
    }
}
