<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PushSubscriptionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'endpoint' => [
                'required',
                'string',
                'url',
                'max:4096',
            ],
            'keys.p256dh' => [
                'required',
                'string',
                'max:1024',
            ],
            'keys.auth' => [
                'required',
                'string',
                'max:1024',
            ],
            'content_encoding' => [
                'nullable',
                'string',
                'max:32',
            ],
        ]);

        $endpoint = $validated['endpoint'];
        $endpointHash = hash('sha256', $endpoint);
        PushSubscription::updateOrCreate(
            [
                'endpoint_hash' => $endpointHash,
            ],
            [
                'user_id' => Auth::id(),
                'endpoint' => $endpoint,
                'public_key' => $validated['keys']['p256dh'],
                'auth_token' => $validated['keys']['auth'],
                'content_encoding' => $validated['content_encoding']
                    ?? 'aes128gcm',
                'user_agent' => $request->userAgent(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'اشتراک اعلان‌ها با موفقیت ثبت شد.',
        ]);
    }


    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'endpoint' => [
                'required',
                'string',
                'url',
                'max:4096',
            ],
        ]);
        $endpointHash = hash(
            'sha256',
            $validated['endpoint']
        );
        PushSubscription::where('endpoint_hash', $endpointHash)
            ->where('endpoint', $validated['endpoint'])
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'اشتراک اعلان‌ها لغو شد.',
        ]);
    }
}
