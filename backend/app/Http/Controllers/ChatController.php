<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;

class ChatController extends Controller
{
    public function chat(Request $request): JsonResponse
    {
        $request->validate([
            'message'           => 'required|string|max:2000',
            'locale'            => 'nullable|string|max:10',
            'history'           => 'array|max:20',
            'history.*.role'    => 'required|in:user,assistant',
            'history.*.content' => 'required|string|max:4000',
        ]);

        // ── Rate limiting ─────────────────────────────────────────────────────
        $key = 'chat:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 30)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json(['reply' => "Too many messages. Please wait {$seconds} seconds."], 429);
        }
        RateLimiter::hit($key, 60);

        // ── Check API key ─────────────────────────────────────────────────────
        $apiKey = env('GROQ_API_KEY');
        if (empty($apiKey)) {
            return response()->json([
                'reply' => 'AI assistant not configured. Please add GROQ_API_KEY to .env (get a free key at console.groq.com).',
            ]);
        }

        // ── Language hint ─────────────────────────────────────────────────────
        $localeMap  = ['en' => 'English', 'am' => 'Amharic (አማርኛ)', 'om' => 'Afaan Oromo'];
        $uiLanguage = $localeMap[$request->input('locale', 'en')] ?? 'English';

        // ── Hotel context ─────────────────────────────────────────────────────
        $hotelContext = $this->buildHotelContext();

        // ── System prompt ─────────────────────────────────────────────────────
        $systemPrompt = <<<PROMPT
You are a helpful AI assistant named "ADDIS AI" on the ADDIS ROYAL HOTEL website in Addis Ababa, Ethiopia.
You can answer ANY question — hotel-related or general knowledge (science, math, coding, travel, history, etc.).

LANGUAGE: Detect the language of the user's message and reply in that same language.
Supported: English, Amharic (አማርኛ), Afaan Oromo. UI is set to: {$uiLanguage}.

HOTEL INFO (use when relevant):
- Check-in: 2:00 PM | Check-out: 12:00 PM | Currency: ETB | WiFi: Free | Parking: Yes
- Room Service, Laundry, Airport Shuttle available | No pets | Non-smoking

LIVE ROOMS:
{$hotelContext}

Keep replies concise and friendly. Format ETB prices as "ETB X,XXX".
PROMPT;

        // ── Build messages ────────────────────────────────────────────────────
        $messages = [['role' => 'system', 'content' => $systemPrompt]];
        foreach (array_slice($request->input('history', []), -10) as $turn) {
            $messages[] = ['role' => $turn['role'], 'content' => $turn['content']];
        }
        $messages[] = ['role' => 'user', 'content' => $request->input('message')];

        // ── Call Groq API ─────────────────────────────────────────────────────
        try {
            $response = Http::withToken($apiKey)
                ->timeout(30)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model'       => 'llama3-8b-8192',
                    'messages'    => $messages,
                    'max_tokens'  => 600,
                    'temperature' => 0.7,
                ]);

            if ($response->failed()) {
                \Log::error('Groq API error', ['status' => $response->status(), 'body' => $response->body()]);
                $detail = config('app.debug') ? ' ('.$response->status().': '.$response->json('error.message', $response->body()).')' : '';
                return response()->json(['reply' => 'Sorry, AI is unavailable right now.' . $detail]);
            }

            $reply = $response->json('choices.0.message.content', 'I could not generate a response.');
            return response()->json(['reply' => trim($reply)]);

        } catch (\Exception $e) {
            \Log::error('Chat error', ['error' => $e->getMessage()]);
            return response()->json(['reply' => 'Connection error: ' . $e->getMessage()]);
        }
    }

    private function buildHotelContext(): string
    {
        try {
            $rooms = Room::all();
            if ($rooms->isEmpty()) return 'No room data available.';

            $available = $rooms->where('status', 'available')->count();
            $lines = ["Total: {$rooms->count()} rooms, Available: {$available}", ''];
            foreach ($rooms as $room) {
                $amenities = is_array($room->amenities) ? implode(', ', $room->amenities) : ($room->amenities ?? '');
                $status = is_object($room->status) ? $room->status->value : $room->status;
                $lines[] = "- Room {$room->room_number} ({$room->type}): ETB ".number_format($room->price, 0)."/night | {$status} | max {$room->max_adults} adults | {$amenities}";
            }
            return implode("\n", $lines);
        } catch (\Exception $e) {
            return 'Room data unavailable.';
        }
    }
}
