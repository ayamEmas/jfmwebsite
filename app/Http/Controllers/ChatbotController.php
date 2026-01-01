<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
class ChatbotController extends Controller
{
    // System instruction loaded from file (same as JavaScript)
    private $systemInstruction = null;

    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        // Get API key from .env (same as JavaScript gets from window.GEMINI_API_KEY)
        $apiKey = env('GEMINI_API_KEY');
        
        if (!$apiKey) {
            return response()->json([
                'error' => 'API key not configured',
                'message' => 'Maaf, terdapat masalah teknikal. Sila cuba lagi atau hubungi kami melalui http://jfmnew.test/contact untuk maklumat lanjut.'
            ], 500);
        }

        // Load system instruction (same as JavaScript loadSystemInstruction function)
        $systemInstruction = $this->loadSystemInstruction();

        // Try Gemini models in sequence: gemini-2.0-flash -> gemini-2.5-flash -> gemini-2.5-flash-lite -> gemini-3-flash
        $geminiModels = [
            'gemini-2.0-flash',
            'gemini-2.5-flash',
            'gemini-2.5-flash-lite',
            'gemini-3-pro-preview'
        ];

        foreach ($geminiModels as $model) {
            try {
                $response = $this->callGeminiAPI($apiKey, $request->input('message'), $systemInstruction, $model);
                
                if ($response !== null) {
                    return $response; // Success, return response
                }
            } catch (\Exception $e) {
                Log::warning("Gemini API failed for model {$model}, trying next model", [
                    'model' => $model,
                    'message' => $e->getMessage()
                ]);
                // Continue to next model
            }
        }

        // If all Gemini models fail (rate limit, error, etc.), try OpenRouter as fallback
        $openRouterKey = env('OPENROUTER_API_KEY');
        
        if (!$openRouterKey) {
            // No fallback available, return error
            return response()->json([
                'error' => 'RATE_LIMIT',
                'message' => 'Maaf, Chatbot kami terdapat masalah teknikal buat masa ini. Sila hubungi kami melalui http://jfmnew.test/contact untuk maklumat lanjut.'
            ], 429);
        }

        try {
            $response = $this->callOpenRouterAPI($openRouterKey, $request->input('message'), $systemInstruction);
            
            if ($response !== null) {
                return $response;
            }
        } catch (\Exception $e) {
            Log::error('OpenRouter API also failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        // If all APIs fail, return error
        return response()->json([
            'error' => 'RATE_LIMIT',
            'message' => 'Maaf, Chatbot kami terdapat masalah teknikal buat masa ini. Sila hubungi kami melalui http://jfmnew.test/contact untuk maklumat lanjut.'
        ], 429);
    }

    // Call Gemini API with specified model
    private function callGeminiAPI($apiKey, $userMessage, $systemInstruction, $model = 'gemini-2.5-flash')
    {
        $response = Http::withHeaders([
            'x-goog-api-key' => $apiKey,
            'Content-Type' => 'application/json',
        ])->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => $userMessage
                        ]
                    ]
                ]
            ],
            'systemInstruction' => [
                'parts' => [
                    [
                        'text' => $systemInstruction
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.7,
            ]
        ]);

        if ($response->successful()) {
            $responseData = $response->json();
            
            // Extract text from response
            if (isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
                return response()->json([
                    'response' => $responseData['candidates'][0]['content']['parts'][0]['text'],
                    'model' => $model // Return model name (e.g., 'gemini-2.5-flash')
                ]);
            } else {
                Log::error('Unexpected Gemini API response structure', ['response' => $responseData]);
                return null; // Return null to trigger fallback
            }
        } else {
            $statusCode = $response->status();
            $errorData = $response->json();
            
            $errorType = 'unknown';
            if ($statusCode === 429) {
                $errorType = 'rate limit (RPM/RPD)';
            } elseif ($statusCode === 503) {
                $errorType = 'service unavailable';
            } elseif ($statusCode === 500) {
                $errorType = 'server error';
            }
            
            Log::warning('Gemini API error', [
                'model' => $model,
                'status' => $statusCode,
                'error' => $errorData
            ]);

            // If rate limit (429) or service unavailable, return null to trigger next model/fallback
            if ($statusCode === 429 || $statusCode === 503 || $statusCode === 500) {
                return null; // Trigger next model or OpenRouter fallback
            }
            
            // For other errors, also try next model/fallback
            return null;
        }
    }

    // Call OpenRouter API (fallback when Gemini fails)
    private function callOpenRouterAPI($apiKey, $userMessage, $systemInstruction)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
            'HTTP-Referer' => env('APP_URL', 'http://jfmnew.test'),
            'X-Title' => 'JFM Corporation Chatbot',
        ])->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => 'google/gemini-2.0-flash-exp:free', // Using Gemini model via OpenRouter
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $systemInstruction
                ],
                [
                    'role' => 'user',
                    'content' => $userMessage
                ]
            ],
            'temperature' => 0.7,
        ]);

        if ($response->successful()) {
            $responseData = $response->json();
            
            // Extract text from OpenRouter response (OpenAI-compatible format)
            if (isset($responseData['choices'][0]['message']['content'])) {
                return response()->json([
                    'response' => $responseData['choices'][0]['message']['content'],
                    'model' => 'google/gemini-2.0-flash', // Try standard name
                ]);
            } else {
                Log::error('Unexpected OpenRouter API response structure', ['response' => $responseData]);
                return response()->json([
                    'error' => 'Unexpected response format',
                    'message' => 'Maaf, terdapat masalah teknikal. Sila cuba lagi atau hubungi kami melalui http://jfmnew.test/contact untuk maklumat lanjut.'
                ], 500);
            }
        } else {
            $statusCode = $response->status();
            $errorData = $response->json();
            
            Log::error('OpenRouter API error', [
                'status' => $statusCode,
                'error' => $errorData
            ]);

            // Handle specific error codes (OpenRouter is final fallback, so return error)
            if ($statusCode === 429) {
                return response()->json([
                    'error' => 'RATE_LIMIT',
                    'message' => 'Maaf, Chatbot kami terdapat masalah teknikal buat masa ini. Sila hubungi kami melalui http://jfmnew.test/contact untuk maklumat lanjut.'
                ], 429);
            } elseif ($statusCode === 503 || $statusCode === 500) {
                return response()->json([
                    'error' => 'SERVICE_UNAVAILABLE',
                    'message' => 'Maaf, Chatbot kami terdapat masalah teknikal buat masa ini. Sila hubungi kami melalui http://jfmnew.test/contact untuk maklumat lanjut.'
                ], $statusCode);
            } else {
                return response()->json([
                    'error' => 'API_ERROR',
                    'message' => 'Maaf, Terdapat masalah teknikal. Sila cuba lagi atau hubungi kami melalui http://jfmnew.test/contact untuk maklumat lanjut.'
                ], $statusCode);
            }
        }
    }

    // Load system instruction from file (same as JavaScript loadSystemInstruction function)
    private function loadSystemInstruction()
    {
        // Check if already loaded (caching, same pattern as JavaScript)
        if ($this->systemInstruction !== null) {
            return $this->systemInstruction;
        }

        try {
            $filePath = storage_path('app/chatbot-system-instruction.txt');
            if (file_exists($filePath)) {
                $this->systemInstruction = trim(file_get_contents($filePath));
                return $this->systemInstruction;
            }
        } catch (\Exception $e) {
            Log::warning('Failed to load system instruction file', ['error' => $e->getMessage()]);
        }

        // Fallback to default if file fails to load (same as JavaScript fallback)
        $this->systemInstruction = "You are a Chatbot for this website, answer in bahasa malaysia and short answer. Any input you receive, you should answer 'Sorry! Our Chatbot is currently under maintenance. Contact us at http://jfmnew.test/contact to learn more.'";
        return $this->systemInstruction;
    }
}

