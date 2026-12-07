<?php

namespace App\Observers;

use App\Models\Story;
use App\Services\WebPushService;
use Illuminate\Support\Facades\DB;

class StoryObserver
{
    public function created(Story $story): void
    {
        if ($story->is_active) {
            $this->sendNotification($story);
        }
    }

    public function updated(Story $story): void
    {
        if (
            $story->wasChanged('is_active') &&
            $story->is_active
        ) {
            $this->sendNotification($story);
        }
    }

    private function sendNotification(Story $story): void
    {
        DB::afterCommit(function () use ($story) {
            try {
                $story->loadMissing('member');

                $caption = $story->caption ?: 'استوری جدیدی منتشر شده است.';

                app(WebPushService::class)->sendToAll(
                    'استوری جدید در سمفونی رنگ',
                    $caption,
                    url('/')
                );
            } catch (\Throwable $e) {
                report($e);
            }
        });
    }
}
