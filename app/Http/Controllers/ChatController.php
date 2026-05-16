<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIService;
use App\Models\Chat;

class ChatController extends Controller
{
    public function send(Request $request, AIService $ai)
    {
        $user = auth()->user();

        $message = $request->message;

        $reply = $ai->reply($message, $user);

        Chat::create([
            'user_id' => $user->id,
            'message' => $message,
            'reply' => $reply
        ]);

        return response()->json([
            'reply' => $reply
        ]);
    }
}