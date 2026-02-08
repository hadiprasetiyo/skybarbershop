<?php

namespace App\Filament\Widgets;

use App\Models\DataBooking;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TopCollectionChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Top 10 Model Potongan Terfavorit Berdasarkan Jumlah Booking';
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        // Ambil top 10 collection berdasarkan jumlah booking
        $topCollections = DataBooking::select('data_collection_id', DB::raw('COUNT(*) as total'))
            ->groupBy('data_collection_id')
            ->orderByDesc('total')
            ->take(10)
            ->with('collection:id,nama_model')
            ->get();

        // Ambil label (nama model) dan total booking
        $labels = $topCollections->map(fn ($item) => optional($item->collection)->nama_model ?? 'Tidak diketahui')->toArray();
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
                    'borderWidth' => 0,
                    'hoverBorderColor' => '#ffffff',
                    'hoverBorderWidth' => 2,
                    'borderRadius' => 6,
                    'barThickness' => 30,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => ['display' => false],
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
                    'grid' => ['display' => false],
                    'ticks' => [
                        'font' => ['size' => 12, 'weight' => '500'],
                        'color' => '#6b7280',
                    ],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'grid' => ['color' => 'rgba(156, 163, 175, 0.1)'],
                    'ticks' => [
                        'font' => ['size' => 12, 'weight' => '500'],
                        'color' => '#6b7280',
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}