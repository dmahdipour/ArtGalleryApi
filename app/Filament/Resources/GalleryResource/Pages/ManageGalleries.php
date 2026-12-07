<?php

namespace App\Filament\Resources\GalleryResource\Pages;

use App\Filament\Resources\GalleryResource;
use App\Services\WebPushService;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageGalleries extends ManageRecords
{
    protected static string $resource = GalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('ایجاد گالری جدید')
                ->after(function ($record) {

                    // ارسال اعلان پوش برای گالری‌های فعال
                    if ((bool) $record->status) {
                        try {
                            app(WebPushService::class)->sendToAll(
                                'گالری جدید در سمفونی رنگ',
                                'گالری جدید با عنوان «' . $record->title . '» در سایت سمفونی رنگ قرار گرفت. برای مشاهده روی اعلان کلیک کنید.',
                                url('/gallery/' . $record->slug)
                            );
                        } catch (\Throwable $e) {
                            report($e);
                        }
                    }
                }),
        ];
    }
}
