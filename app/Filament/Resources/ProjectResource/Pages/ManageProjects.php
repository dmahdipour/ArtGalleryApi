<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Filament\Resources\ProjectResource;
use App\Services\MeliPayamakService;
use App\Services\WebPushService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Facades\Log;

class ManageProjects extends ManageRecords
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->after(function ($record) {

                    Log::info('Project CreateAction after() executed', [
                        'project_id' => $record->id,
                        'project_name' => $record->name_fa,
                        'status' => $record->status,
                        'uuid' => $record->uuid,
                    ]);

                    // ایجاد تصویر بندانگشتی
                    ProjectResource::generateThumbnail($record);

                    // ارسال پیامک به مدیر
                    try {
                        app(MeliPayamakService::class)->sendPattern(
                            $record->member->name_fa,
                            config('services.melipayamak.admin_phone'),
                            config('services.melipayamak.body_ids.new_project')
                        );
                    } catch (\Throwable $e) {
                        report($e);
                    }

                    // ارسال اعلان پوش
                    if ((bool) $record->status) {
                        try {
                            Log::info('Attempting to send project push notification', [
                                'project_id' => $record->id,
                            ]);

                            app(WebPushService::class)->sendToAll(
                                'تابلوی جدید در سمفونی رنگ',
                                'تابلوی «' . $record->name_fa . '» توسط «' . $record->member->name_fa . '» در سایت سمفونی رنگ افزوده شد. برای مشاهده روی اعلان کلیک کنید.',
                                url('/project/' . $record->uuid)
                            );

                            Log::info('Project push notification method completed', [
                                'project_id' => $record->id,
                            ]);
                        } catch (\Throwable $e) {
                            Log::error('Project push notification failed', [
                                'project_id' => $record->id,
                                'error' => $e->getMessage(),
                            ]);

                            report($e);
                        }
                    } else {
                        Log::warning('Project push skipped: status is false', [
                            'project_id' => $record->id,
                        ]);
                    }
                }),
        ];
    }
}
