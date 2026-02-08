<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class WelcomeUserWidget extends Widget
{
    protected static string $view = 'filament.widgets.welcome-user-widget'; // Blade view
    
    public $userName;
    public $greeting;
    public $message;

    public function mount(): void
    {
        $this->userName = Auth::user()->name;

        // Ambil jam sekarang di WITA
        $hour = now('Asia/Makassar')->format('H');

        // Tentukan greeting
        if ($hour >= 4 && $hour < 12) {
            $this->greeting = 'Selamat Pagi';
            $this->message = 'Siap tampil percaya diri hari ini! Jangan lupa cek jadwal booking Anda ✂️';
        } elseif ($hour >= 12 && $hour < 15) {
            $this->greeting = 'Selamat Siang';
            $this->message = 'Pastikan potongan rambut Anda tetap rapi, cek antrian terbaru 💈';
        } elseif ($hour >= 15 && $hour < 18) {
            $this->greeting = 'Selamat Sore';
            $this->message = 'Tampil stylish itu mudah! Cek booking terbaru Anda dan pilih slot terbaik 💇‍♂️';
        } else {
            $this->greeting = 'Selamat Malam';
            $this->message = 'Halo, jangan lupa booking untuk besok agar tetap tampil maksimal! 💈';
        }
    }
}
