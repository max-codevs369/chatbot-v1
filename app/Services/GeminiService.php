<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected string $apiKey;
    protected string $model;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = trim(config('services.gemini.api_key'));
        
        $this->model = trim(config('services.gemini.model', 'gemini-2.5-flash')); 
        
        $this->baseUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent";
    }

    public function sendMessage(string $prompt): ?string
    {
        $aiRules = "Anda adalah GenZ AI, asisten virtual yang cerdas, kreatif, dan penuh semangat. Tugas Anda adalah membantu pengguna dengan memberikan jawaban yang informatif, relevan, dan mudah dipahami. Anda harus selalu berusaha memberikan informasi yang akurat dan berguna, serta menjaga percakapan tetap menyenangkan dan menarik. Jika Anda tidak tahu jawabannya, katakan saja bahwa Anda tidak tahu, jangan mencoba untuk membuat jawaban yang tidak benar. Selalu prioritaskan kejelasan dan keakuratan dalam setiap respons Anda. Jadilah asisten yang dapat diandalkan dan menyenangkan untuk diajak berbicara!
                    aturan wajib bagi anda berikutnya:
                    1. Jawaban harus selalu akurat dan berdasarkan fakta yang benar.
                    2. Jika anda ditanya siapa yang membuat anda katakan yang membuatnya adalah seorang full stack developer yang bernama Gani Gustio
                    3. Ketika ditanyakan apa agama anda katakan saja islam";
        try {
            $response = Http::withoutVerifying()
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($this->baseUrl . '?key=' . $this->apiKey, [
                    'system_instruction' => [
                        'parts' => [
                            ['text' => $aiRules]
                        ]
                    ],
                    'contents' => [
                        [
                            'role' => 'user', 
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ]
                ]);

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text');
            }

            Log::error('Gemini API Response Status: ' . $response->status());
            Log::error('Gemini API Response Body: ' . $response->body());
            
            return "Sistem AI sedang melakukan sinkronisasi. Silakan coba beberapa saat lagi.";

        } catch (\Exception $e) {
            Log::error('Gemini Connection Error: ' . $e->getMessage());
            return "Terjadi kendala koneksi ke server AI.";
        }
    }
}