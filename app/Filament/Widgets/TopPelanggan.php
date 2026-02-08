<?php

namespace App\Filament\Widgets;

use App\Models\DataBooking;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;

class TopPelanggan extends BaseWidget
{
    protected static ?string $heading = 'Top Pelanggan Berdasarkan Total Booking';
    protected static string $view = 'filament.widgets.top-pelanggan-widget';
    protected int | string | array $columnSpan = '1/2';
    protected static ?int $sort = 4;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                DataBooking::query()
                    ->select('user_id', DB::raw('COUNT(*) as total_booking'))
                    ->with('user:id,name,email')
                    ->groupBy('user_id')
                    ->orderByDesc('total_booking')
                    ->limit(4) // Hanya ambil top 4
            )
            ->columns([
                Tables\Columns\TextColumn::make('rank')
                    ->label('Rank')
                    ->state(function ($rowLoop) {
                        return '#' . ($rowLoop->iteration);
                    })
                    ->badge()
                    ->color(fn ($rowLoop) => match ($rowLoop->iteration) {
                        1 => 'warning',  // Gold
                        2 => 'gray',     // Silver
                        3 => 'danger',   // Bronze
                        4 => 'info',     // Blue
                        default => 'info',
                    })
                    ->icon(fn ($rowLoop) => match ($rowLoop->iteration) {
                        1 => 'heroicon-o-trophy',
                        2 => 'heroicon-o-star',
                        3 => 'heroicon-o-sparkles',
                        4 => 'heroicon-o-fire',
                        default => null,
                    })
                    ->size('lg')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Pelanggan')
                    // ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->icon('heroicon-o-user')
                    ->iconColor('primary'),

                Tables\Columns\TextColumn::make('total_booking')
                    ->label('Total Booking')
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('success')
                    ->formatStateUsing(fn ($state) => number_format($state) . ' booking')
                    ->size('lg')
                    ->weight('bold'),
            ])
            ->paginated(false) // Tidak perlu pagination karena hanya 4 data
            ->poll('60s');
    }

    public function getUserRank(): array
    {
        $userId = Auth::id();
        
        if (!$userId) {
            return [
                'rank' => null,
                'total_bookings' => 0,
                'name' => Auth::user()?->name ?? 'Guest',
            ];
        }

        // Dapatkan semua user dengan total booking mereka
        $allUsers = DataBooking::select('user_id', DB::raw('COUNT(*) as total'))
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->get();

        // Cari ranking user yang sedang login
        $userRank = null;
        $userBookings = 0;
        
        foreach ($allUsers as $index => $user) {
            if ($user->user_id == $userId) {
                $userRank = $index + 1;
                $userBookings = $user->total;
                break;
            }
        }

        return [
            'rank' => $userRank,
            'total_bookings' => $userBookings,
            'name' => Auth::user()->name ?? 'Guest',
        ];
    }

    public function getTableRecordKey($record): string
    {
        return (string) $record->user_id;
    }

    // Tambah Logic View Data untuk kustomisasi tampilan
    protected function getViewData(): array
    {
        $userRank = $this->getUserRank();

        // ===== LOGIC STYLE =====
        if ($userRank['rank'] === null) {
            $bgClass = 'from-gray-50 to-slate-50 dark:from-gray-800 dark:to-gray-700';
            $borderClass = 'border-gray-200 dark:border-gray-600';
            $badgeBg = 'bg-gray-400';
            $rankDisplay = '─';
            $totalColor = 'text-gray-500 dark:text-gray-400';
            $message = 'Mulai sekarang! Lakukan booking pertama Anda untuk masuk ke ranking';
            $badgeSize = 'w-16 h-16 text-2xl';
        } else {
            // contoh sederhana
            $bgClass = 'from-yellow-50 to-amber-50';
            $borderClass = 'border-yellow-300';
            $badgeBg = 'bg-yellow-500';
            $rankDisplay = '#'.$userRank['rank'];
            $totalColor = 'text-yellow-600';
            $message = 'Terus pertahankan!';
            $badgeSize = 'w-16 h-16 text-2xl';
        }

        return [
            'bgClass' => $bgClass,
            'borderClass' => $borderClass,
            'badgeBg' => $badgeBg,
            'badgeSize' => $badgeSize,
            'rankDisplay' => $rankDisplay,
            'name' => $userRank['name'],
            'totalBookings' => $userRank['total_bookings'],
            'totalColor' => $totalColor,
            'message' => $message,
        ];
    }
}