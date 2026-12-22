<?php

namespace App\Filament\Pages;

use App\Models\Capster;
use Filament\Pages\Page;
use App\Models\JamAntrian;
use App\Models\DataBooking;
use App\Models\DataCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;
use App\Filament\Resources\UserBookingResource;

class FormBooking extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static string $view = 'filament.pages.form-booking';
    protected static bool $shouldRegisterNavigation = false;

    public ?DataCollection $modelPotongan = null;
    public $availableSlots = [];
    public Collection $availableCapster;
    public $userId;
    public $userName;
    public $jam;
    public $capster;

    public function mount(): void
    {

        $this->userId = Auth::id();
        $this->userName = Auth::user()->name;

        $modelId = request()->get('model_id');
        if ($modelId) {
            $this->modelPotongan = DataCollection::find($modelId);
        }

        // total semua capster
        $totalCapster = Capster::count();

        $allSlots = JamAntrian::with(['tanggalAntrian', 'bookings' => fn ($q) => $q->aktif()])
            ->whereHas('tanggalAntrian', fn ($q) => $q->whereDate('slot_tanggal', '>=', today(JamAntrian::ZONA_WAKTU)->toDateString()))
            ->get();

        // hanya jam yang belum lewat dan belum penuh (jumlah capster booked < total capster)
        $this->availableSlots = $allSlots->filter(function ($slot) use ($totalCapster) {
            return !$slot->sudahLewat() && $slot->bookings->unique('capster_id')->count() < $totalCapster;
        })->values();

        $this->availableCapster = collect();
    }

    public function loadCapster()
    {
        $this->capster = null;

        if (!$this->jam) {
            $this->availableCapster = collect();
            return;
        }

        $this->availableCapster = Capster::whereDoesntHave('bookings', function ($q) {
            $q->aktif()->where('jam_antrian_id', $this->jam);
        })->get();
    }

    public function saveBooking()
    {
        $this->validate([
            'jam' => 'required|exists:jam_antrian,id',
            'capster' => 'required|exists:capsters,id',
        ]);

        $slot = JamAntrian::with('tanggalAntrian')->findOrFail($this->jam);
        $capster = Capster::findOrFail($this->capster);

        // id jam bisa dikirim langsung lewat Livewire, jadi jangan hanya andalkan daftar pilihan
        if ($slot->sudahLewat()) {
            Notification::make()
                ->title('Jam tersebut sudah lewat, pilih jam lain.')
                ->danger()
                ->send();
            return;
        }

        // cek capster sudah dibooking?
        $isBooked = DataBooking::aktif()->where('capster_id', $capster->id)
            ->where('jam_antrian_id', $slot->id)
            ->exists();

        if ($isBooked) {
            Notification::make()
                ->title('Capster sudah dibooking di jam tersebut.')
                ->danger()
                ->send();
            return;
        }

        // simpan booking
        DataBooking::create([
            'user_id' => $this->userId,
            'data_collection_id' => $this->modelPotongan->id,
            'jam_antrian_id' => $slot->id,
            'capster_id' => $capster->id,
            'status' => 1,
        ]);

        // refresh ulang daftar slot
        $this->mount();

        Notification::make()
            ->title('Booking berhasil dibuat!')
            ->success()
            ->send();
        
        return redirect(UserBookingResource::getUrl('index'));
    }
}
