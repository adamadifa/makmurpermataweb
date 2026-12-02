<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AidaChatController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
            'sessionId' => 'nullable|string|max:100',
        ]);

        $aidaUrl = config('services.aida.url', 'http://127.0.0.1:3000');
        $sessionId = $validated['sessionId'] ?? ('web-' . $request->ip());

        try {
            $response = Http::timeout(25)->post($aidaUrl . '/api/test-chat', [
                'message' => trim($validated['message']),
                'sessionId' => $sessionId,
            ]);

            if ($response->failed()) {
                return response()->json([
                    'success' => false,
                    'error' => $response->json('error') ?? 'Aida sedang sibuk, silakan coba beberapa saat lagi.',
                ], $response->status());
            }

            return response()->json($response->json());
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error' => 'Tidak dapat terhubung ke layanan CS Aida saat ini.',
            ], 503);
        }
    }

    public function reset(Request $request)
    {
        $aidaUrl = config('services.aida.url', 'http://127.0.0.1:3000');
        $sessionId = $request->input('sessionId', 'web-' . $request->ip());

        try {
            Http::timeout(10)->post($aidaUrl . '/api/clear-session', [
                'sessionId' => $sessionId,
            ]);
        } catch (\Throwable $e) {
            // Abaikan error reset agar UI tetap bersih
        }

        return response()->json(['success' => true]);
    }
}
