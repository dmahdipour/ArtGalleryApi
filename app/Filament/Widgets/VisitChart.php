<?php

namespace App\Filament\Widgets;

use App\Models\Visit;
use Filament\Widgets\ChartWidget;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class VisitChart extends ChartWidget
{
    use HasWidgetShield;
    
    protected ?string $heading = 'نمودار آمار بازدید سایت';

    protected ?string $description = 'تعداد بازدیدهای ثبت‌شده در بازه زمانی انتخاب‌شده';

    public ?string $filter = '7';

    protected function getFilters(): ?array
    {
        return [
            '7' => '۷ روز اخیر',
            '30' => '۳۰ روز اخیر',
            '365' => '۱۲ ماه اخیر',
        ];
    }

    protected function getData(): array
    {
        $days = match ($this->filter) {
            '30' => 30,
            '365' => 365,
            default => 7,
        };

        $startDate = now()
            ->subDays($days - 1)
            ->startOfDay();

        $endDate = now()->endOfDay();

        $visits = Visit::query()
            ->selectRaw('DATE(created_at) as visit_date, COUNT(*) as total')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'visit_date');

        $labels = [];
        $data = [];

        $date = $startDate->copy();

        while ($date->lte($endDate)) {
            $key = $date->toDateString();

            $labels[] = $date->translatedFormat('j M');
            $data[] = (int) ($visits[$key] ?? 0);

            $date->addDay();
        }

        return [
            'datasets' => [
                [
                    'label' => 'تعداد بازدید',
                    'data' => $data,
                    'borderColor' => '#8d7650',
                    'backgroundColor' => 'rgba(141, 118, 80, 0.15)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
