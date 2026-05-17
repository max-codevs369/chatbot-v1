<?php

namespace App\Http\Controllers;

use App\Models\{Conversation};
use App\Services\{GeminiService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Log};

class ChatController extends Controller
{
    protected GeminiService $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string',
            'conversation_id' => 'nullable|exists:conversations,id'
        ]);

        try {
            DB::beginTransaction();

            $userId = $request->user()->id ?? 1; 

            $conversation = Conversation::find($request->conversation_id);
            if (!$conversation) {
                $conversation = Conversation::create([
                    'user_id' => $userId,
                    'title' => substr($request->prompt, 0, 30) . '...' 
                ]);
            }

            $conversation->messages()->create([
                'role' => 'user',
                'content' => $request->prompt
            ]);

            DB::commit(); 

            $aiResponse = $this->geminiService->sendMessage($request->prompt);

            $aiMessage = $conversation->messages()->create([
                'role' => 'model',
                'content' => $aiResponse
            ]);

            return response()->json([
                'status' => 'success',
                'conversation_id' => $conversation->id,
                'response' => $aiMessage->content
            ]);

        } catch (\Exception $e) {
            DB::rollBack(); 
            Log::error('Chat Controller Error: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'Sistem sedang memproses antrean. Silakan coba lagi.'
            ], 500);
        }
    }
}