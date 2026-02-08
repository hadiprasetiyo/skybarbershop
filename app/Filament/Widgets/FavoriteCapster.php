<?php
namespace App\Filament\Widgets;

use App\Models\DataBooking;
use Illuminate\Support\Facades\DB;
use Filament\Widgets\ChartWidget;

class FavoriteCapster extends ChartWidget
{
    protected static ?string $heading = 'Top Capster Terfavorit Berdasarkan Jumlah Booking';
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = '1/2';

    protected function getData(): array
    {
        // Ambil top 10 capster berdasarkan jumlah booking
        $topCollections = DataBooking::select('capster_id', DB::raw('COUNT(*) as total'))
            ->groupBy('capster_id')
            ->orderByDesc('total')
            ->take(10)
            ->with('capster:id,name')
            ->get();

        // Ambil label (nama capster) dan total booking
        $labels = $topCollections->map(fn ($item) => optional($item->capster)->name ?? 'Tidak diketahui')->toArray();
        $totals = $topCollections->pluck('total')->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Total Booking',
                    'data' => $totals,
                    'backgroundColor' => [
                        'rgba(59, 130, 246, 0.7)',
                        'rgba(16, 185, 129, 0.7)',
                        'rgba(245, 158, 11, 0.7)',
                        'rgba(239, 68, 68, 0.7)',
                        'rgba(139, 92, 246, 0.7)',
                        'rgba(236, 72, 153, 0.7)',
                        'rgba(34, 197, 94, 0.7)',
                        'rgba(2, 132, 199, 0.7)',
                        'rgba(250, 204, 21, 0.7)',
                        'rgba(107, 114, 128, 0.7)',
                    ],
                    'hoverBackgroundColor' => [
                        'rgba(59, 130, 246, 0.9)',
                        'rgba(16, 185, 129, 0.9)',
                        'rgba(245, 158, 11, 0.9)',
                        'rgba(239, 68, 68, 0.9)',
                        'rgba(139, 92, 246, 0.9)',
                        'rgba(236, 72, 153, 0.9)',
                        'rgba(34, 197, 94, 0.9)',
                        'rgba(2, 132, 199, 0.9)',
                        'rgba(250, 204, 21, 0.9)',
                        'rgba(107, 114, 128, 0.9)',
                    ],
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                    'hoverBorderWidth' => 3,
                    'hoverOffset' => 10,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'right',
                    'labels' => [
                        'font' => [
                            'size' => 12,
                            'weight' => '500',
                        ],
                        'color' => '#6b7280',
                        'padding' => 15,
                        'usePointStyle' => true,
                    ],
                ],
                'tooltip' => [
                    'enabled' => true,
                    'backgroundColor' => 'rgba(0, 0, 0, 0.9)',
                    'titleColor' => '#ffffff',
                    'titleFont' => [
                        'size' => 14,
                        'weight' => 'bold',
                    ],
                    'bodyColor' => '#ffffff',
                    'bodyFont' => [
                        'size' => 13,
                    ],
                    'borderColor' => 'rgba(255, 255, 255, 0.2)',
                    'borderWidth' => 1,
                    'cornerRadius' => 8,
                    'padding' => 16,
                    'displayColors' => true,
                    'boxWidth' => 12,
                    'boxHeight' => 12,
                    'usePointStyle' => true,
                ],
            ],
            'scales' => [
                'x' => [
                    'display' => false,
                ],
                'y' => [
                    'display' => false,
                ],
            ],
        ];
    }
}