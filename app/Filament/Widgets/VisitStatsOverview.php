<?php

namespace App\Filament\Widgets;

use App\Models\Visit;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class VisitStatsOverview extends StatsOverviewWidget
{
    use HasWidgetShield;

    protected function getStats(): array
    {
        $today = Visit::whereDate('created_at', today())->count();

        $month = Visit::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $total = Visit::count();

        $uniqueToday = Visit::whereDate('created_at', today())
            ->distinct('ip_address')
            ->count('ip_address');

        $loggedInToday = Visit::whereDate('created_at', today())
            ->whereNotNull('user_id')
            ->count();

        return [
            Stat::make('بازدید امروز', number_format($today))
                ->description('تعداد کل بازدیدهای امروز')
                ->descriptionIcon('heroicon-m-eye')
                ->color('success'),

            Stat::make('بازدید این ماه', number_format($month))
                ->description('تعداد بازدیدهای ماه جاری')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),

            Stat::make('بازدید کل', number_format($total))
                ->description('از ابتدای فعالیت سایت')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('primary'),

            Stat::make('بازدیدکنندگان یکتا امروز', number_format($uniqueToday))
                ->description('بر اساس IP بازدیدکنندگان')
                ->descriptionIcon('heroicon-m-users')
                ->color('warning'),

            Stat::make('بازدید کاربران واردشده', number_format($loggedInToday))
                ->description('بازدید کاربران عضو در امروز')
                ->descriptionIcon('heroicon-m-user')
                ->color('gray'),
        ];
    }
}
