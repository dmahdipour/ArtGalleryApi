<?php

namespace App\Filament\Resources\StoryResource\Pages;

use App\Filament\Resources\StoryResource;
use App\Services\WebPushService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageStories extends ManageRecords
{
    protected static string $resource = StoryResource::class;
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('ایجاد استوری جدید')
                ->after(function ($record) {
                    // ارسال اعلان فقط برای استوری‌های فعال
                    if ((bool) $record->is_active) {
                        try {
                            $record->loadMissing('member');
                            $artistName = $record->member?->name_fa ?? 'هنرمند';
                            app(WebPushService::class)->sendToAll(
                                'استوری جدید در سمفونی رنگ',
                                'داستان جدیدی توسط «' . $artistName .
                                '» در سایت سمفونی رنگ قرار گرفت. برای مشاهده روی اعلان کلیک کنید.',
                                url('/')
                            );
                        } catch (\Throwable $e) {
                            report($e);
                        }
                    }
                }),
        ];
    }
}
