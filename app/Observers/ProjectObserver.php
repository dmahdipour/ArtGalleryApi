<?php

namespace App\Observers;

use App\Models\Project;
use App\Services\WebPushService;
use Illuminate\Support\Facades\DB;

class ProjectObserver
{
    public function created(Project $project): void
    {
        if ((bool) $project->status) {
            $this->sendNotification($project);
        }
    }

    public function updated(Project $project): void
    {
        if (
            $project->wasChanged('status') &&
            (bool) $project->status
        ) {
            $this->sendNotification($project);
        }
    }

    private function sendNotification(Project $project): void
    {
        DB::afterCommit(function () use ($project) {
            try {
                app(WebPushService::class)->sendToAll(
                    'تابلوی جدید در سمفونی رنگ',
                    $project->name_fa,
                    url('/project/' . $project->uuid)
                );
            } catch (\Throwable $e) {
                report($e);
            }
        });
    }
}
