<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $user = auth()->user();

        // Save message to database if needed

        broadcast(new MessageSent($request->message, $user))->toOthers();

        return response()->json(['status' => 'Message sent!']);
    }
}
