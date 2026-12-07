<?php

namespace App\Observers;

use App\Models\Story;
use App\Services\WebPushService;
use Illuminate\Support\Facades\DB;

class StoryObserver
{
    public function created(Story $story): void
    {
        if ((bool) $story->is_active) {
            $this->sendNotification($story);
        }
    }

    public function updated(Story $story): void
    {
        if (
            $story->wasChanged('is_active') &&
            (bool) $story->is_active
        ) {
            $this->sendNotification($story);
        }
    }

    private function sendNotification(Story $story): void
    {
        DB::afterCommit(function () use ($story) {
            try {
                $story->loadMissing('member');

                $artistName = $story->member?->name_fa ?? 'هنرمند';

                app(WebPushService::class)->sendToAll(
                    'داستان جدید در سمفونی رنگ',
                    'داستان جدیدی توسط «' . $artistName . '» در سایت سمفونی رنگ قرار گرفت. برای مشاهده روی اعلان کلیک کنید.',
                    url('/')
                );

            } catch (\Throwable $e) {
                report($e);
            }
        });
    }
}
