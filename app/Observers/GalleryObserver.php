<?php

namespace App\Observers;

use App\Models\Gallery;
use App\Services\WebPushService;
use Illuminate\Support\Facades\DB;

class GalleryObserver
{
    public function created(Gallery $gallery): void
    {
        if ($gallery->status) {
            $this->sendNotification($gallery);
        }
    }

    public function updated(Gallery $gallery): void
    {
        if (
            $gallery->wasChanged('status') &&
            $gallery->status
        ) {
            $this->sendNotification($gallery);
        }
    }

    private function sendNotification(Gallery $gallery): void
    {
        DB::afterCommit(function () use ($gallery) {
            try {
                app(WebPushService::class)->sendToAll(
                    'گالری جدید در سمفونی رنگ',
                    $gallery->title,
                    url('/gallery/' . $gallery->slug)
                );
            } catch (\Throwable $e) {
                report($e);
            }
        });
    }
}
