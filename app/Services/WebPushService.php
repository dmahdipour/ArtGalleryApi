<?php

namespace App\Services;

use App\Models\PushSubscription;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;
use Throwable;

class WebPushService
{
    /**
     * ارسال اعلان به تمام دستگاه‌های مشترک‌شده
     */
    public function sendToAll(
        string $title,
        string $body,
        string $url = '/'
    ): array {
        $publicKey = config('webpush.vapid.public_key');
        $privateKey = config('webpush.vapid.private_key');
        $subject = config('webpush.vapid.subject');

        if (! $publicKey || ! $privateKey || ! $subject) {
            Log::error('Web Push VAPID configuration is incomplete.');

            return [
                'success' => 0,
                'failed' => 0,
                'removed' => 0,
            ];
        }

        $webPush = new WebPush([
            'VAPID' => [
                'subject' => $subject,
                'publicKey' => $publicKey,
                'privateKey' => $privateKey,
            ],
        ], [
            'TTL' => 60 * 60,
        ]);

        $payload = json_encode([
            'title' => $title,
            'body' => $body,
            'url' => $url,
            'icon' => '/images/icon-192.png',
            'badge' => '/images/icon-192.png',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $result = [
            'success' => 0,
            'failed' => 0,
            'removed' => 0,
        ];

        PushSubscription::query()
            ->orderBy('id')
            ->chunk(100, function ($subscriptions) use (
                $webPush,
                $payload,
                &$result
            ) {
                try {
                    foreach ($subscriptions as $item) {
                        try {
                            $subscription = Subscription::create([
                                'endpoint' => $item->endpoint,
                                'publicKey' => $item->public_key,
                                'authToken' => $item->auth_token,
                                'contentEncoding' => $item->content_encoding,
                            ]);

                            $webPush->queueNotification(
                                $subscription,
                                $payload
                            );
                        } catch (Throwable $e) {
                            $result['failed']++;

                            Log::warning('Invalid Push subscription.', [
                                'subscription_id' => $item->id,
                                'error' => $e->getMessage(),
                            ]);
                        }
                    }

                    foreach ($webPush->flush() as $report) {
                        if ($report->isSuccess()) {
                            $result['success']++;

                            continue;
                        }

                        $result['failed']++;

                        if ($report->isSubscriptionExpired()) {
                            PushSubscription::query()
                                ->where('endpoint', $report->getEndpoint())
                                ->delete();

                            $result['removed']++;
                        }

                        Log::warning('Web Push delivery failed.', [
                            'endpoint' => $report->getEndpoint(),
                            'reason' => $report->getReason(),
                        ]);
                    }
                } catch (Throwable $e) {
                    Log::error('Web Push batch failed.', [
                        'error' => $e->getMessage(),
                    ]);
                }
            });

        Log::info('Web Push delivery completed.', $result);

        return $result;
    }
}
