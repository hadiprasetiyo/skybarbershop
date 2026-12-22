<?php

use App\Filament\Pages\FormBooking;
use App\Models\Capster;
use App\Models\DataBooking;
use App\Models\DataCollection;
use App\Models\JamAntrian;
use App\Models\TanggalAntrian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
    $this->budi = Capster::create(['name' => 'Budi']);
    $this->andi = Capster::create(['name' => 'Andi']);
    $tanggal = TanggalAntrian::create(['slot_tanggal' => now()->addDay()->toDateString()]);
    $this->jam = JamAntrian::create(['tanggal_antrian_id' => $tanggal->id, 'slot_jam' => '10:00:00']);
    $this->model = DataCollection::create(['nama_model' => 'Buzz cut', 'harga' => '35000']);
});

function booking(int $capsterId, int $jamId, int $modelId, int $status = 1): DataBooking
{
    return DataBooking::create([
        'user_id' => User::factory()->create()->id,
        'data_collection_id' => $modelId,
        'jam_antrian_id' => $jamId,
        'capster_id' => $capsterId,
        'status' => $status,
    ]);
}

function slotIds($component): array
{
    return collect($component->get('availableSlots'))->pluck('id')->all();
}

it('tetap menampilkan jam yang baru dibooking sebagian capster', function () {
    booking($this->budi->id, $this->jam->id, $this->model->id);

    $page = Livewire::test(FormBooking::class);

    expect(slotIds($page))->toContain($this->jam->id);
    $page->set('jam', $this->jam->id)->call('loadCapster');
    expect($page->get('availableCapster')->pluck('id')->all())->toBe([$this->andi->id]);
});

it('menyembunyikan jam yang semua capsternya sudah dibooking', function () {
    booking($this->budi->id, $this->jam->id, $this->model->id);
    booking($this->andi->id, $this->jam->id, $this->model->id);

    expect(slotIds(Livewire::test(FormBooking::class)))->not->toContain($this->jam->id);
});

it('menyembunyikan jam yang sudah lewat', function () {
    $this->travelTo(now('Asia/Jakarta')->setTime(12, 0));
    $kemarin = TanggalAntrian::create(['slot_tanggal' => today('Asia/Jakarta')->subDay()->toDateString()]);
    $hariIni = TanggalAntrian::create(['slot_tanggal' => today('Asia/Jakarta')->toDateString()]);
    $lewatKemarin = JamAntrian::create(['tanggal_antrian_id' => $kemarin->id, 'slot_jam' => '15:00:00']);
    $lewatTadi = JamAntrian::create(['tanggal_antrian_id' => $hariIni->id, 'slot_jam' => '11:00:00']);
    $nanti = JamAntrian::create(['tanggal_antrian_id' => $hariIni->id, 'slot_jam' => '14:00:00']);

    expect(slotIds(Livewire::test(FormBooking::class)))
        ->toContain($nanti->id, $this->jam->id)
        ->not->toContain($lewatKemarin->id)
        ->not->toContain($lewatTadi->id);
});

it('menolak booking untuk jam yang sudah lewat', function () {
    $this->travelTo(now('Asia/Jakarta')->setTime(12, 0));
    $hariIni = TanggalAntrian::create(['slot_tanggal' => today('Asia/Jakarta')->toDateString()]);
    $lewat = JamAntrian::create(['tanggal_antrian_id' => $hariIni->id, 'slot_jam' => '09:00:00']);

    Livewire::test(FormBooking::class)
        ->set('modelPotongan', $this->model)
        ->set('jam', $lewat->id)
        ->set('capster', $this->budi->id)
        ->call('saveBooking');

    expect(DataBooking::count())->toBe(0);
});

it('mengosongkan lagi capster yang bookingnya dibatalkan', function () {
    booking($this->budi->id, $this->jam->id, $this->model->id, status: 4);
    booking($this->andi->id, $this->jam->id, $this->model->id);

    $page = Livewire::test(FormBooking::class, [])->set('modelPotongan', $this->model);

    expect(slotIds($page))->toContain($this->jam->id);
    $page->set('jam', $this->jam->id)->call('loadCapster');
    expect($page->get('availableCapster')->pluck('id')->all())->toBe([$this->budi->id]);

    $page->set('capster', $this->budi->id)->call('saveBooking');
    expect(DataBooking::where('capster_id', $this->budi->id)->where('status', 1)->exists())->toBeTrue();
});
