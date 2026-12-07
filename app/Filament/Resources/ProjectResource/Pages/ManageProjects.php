<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Filament\Resources\ProjectResource;
use App\Services\MeliPayamakService;
use App\Services\WebPushService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageProjects extends ManageRecords
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->after(function ($record) {

                    // ایجاد thumbnail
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

                    // ارسال اعلان پوش در صورت فعال بودن تابلو
                    if ((bool) $record->status) {
                        try {
                            app(WebPushService::class)->sendToAll(
                                'تابلوی جدید در سمفونی رنگ',
                                $record->name_fa,
                                url('/project/' . $record->uuid)
                            );
                        } catch (\Throwable $e) {
                            report($e);
                        }
                    }
                }),
        ];
    }
}
