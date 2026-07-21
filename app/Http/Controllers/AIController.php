<?php

namespace App\Http\Controllers;

use App\Models\AIConversation;
use App\Services\AIService;
use Illuminate\Http\Request;

class AIController extends Controller
{
    protected AIService $ai;

    public function __construct(AIService $ai)
    {
        $this->ai = $ai;
    }

    /**
     * Show AI page
     */
    public function index()
    {
        $conversations = AIConversation::where('user_id', auth()->id())
            ->oldest()
            ->get();

        return view('ai.index', compact('conversations'));
    }

    /**
     * Send message to AI
     */
    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $response = $this->ai->ask($request->message);

        AIConversation::create([
            'user_id'  => auth()->id(),
            'question' => $request->message,
            'answer'   => $response['message'],
            'model'    => 'gpt-5.6',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $response['message'],
            ]);
        }

        return back()->with('ai_response', $response['message']);
    }
}