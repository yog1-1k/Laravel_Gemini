<?php

use App\Http\Controllers\GeminiController;
use Illuminate\Support\Facades\Route;

Route::get('home', function () {
    return view('welcome');
});
Route::get('/gemini', [GeminiController::class, 'ask'])->name('gemini.ask');
Route::post('/gemini', [GeminiController::class, 'ask'])->name('gemini.ask.post');
// 



// test json //

// use Illuminate\Support\Facades\Http;



// Route::get('/gemini/models', function () {
//     $apiKey = env('GEMINI_API_KEY');
//     $url = "https://generativelanguage.googleapis.com/v1/models?key={$apiKey}";

//     $response = Http::get($url);
//     $data = $response->json();

//     return response()->json($data);
// });
