<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

Route::get('/contact', function () {
    return view('contactus');})->name('contactus');

Route::post('/contact', [ContactController::class, 'store'])->name('contactus.store');

Route::get('/', function () {
    return view('main');})->name('home');

Route::get('/about', function () {
    return view('about');})->name('aboutus');

// Chatbot system instruction endpoint (protected)
Route::get('/api/chatbot-instruction', function () {
    $filePath = storage_path('app/chatbot-system-instruction.txt');
    
    if (!file_exists($filePath)) {
        return response()->json([
            'error' => 'File not found'
        ], 404);
    }
    
    return response()->json([
        'instruction' => file_get_contents($filePath)
    ]);
})->middleware('web');

// Chatbot API endpoint (protected - API key stays on server)
Route::post('/api/chatbot', [ChatbotController::class, 'chat'])->middleware('web');