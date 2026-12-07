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
                    ProjectResource::generateThumbnail($record);
                   
                    try {
                        app(MeliPayamakService::class)->sendPattern(
                            $record->member->name_fa,
                            config('services.melipayamak.admin_phone'),
                            config('services.melipayamak.body_ids.new_project')
                        );
                    } catch (\Throwable $e) {
                        report($e);
                    }

                    if ((bool) $record->status) {
                        try {
                            app(WebPushService::class)->sendToAll(
                                'تابلوی جدید در سمفونی رنگ',
                                'تابلوی «' . $record->name_fa . '» توسط «' .
                                $record->member->name_fa .
                                '» در سایت سمفونی رنگ افزوده شد. برای مشاهده روی اعلان کلیک کنید.',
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
