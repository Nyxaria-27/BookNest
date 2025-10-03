<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Info;

class InfoSeeder extends Seeder
{
    public function run(): void
    {
        Info::create([
            'title' => 'Selamat Datang di Sistem Kami',
            'content' => '<p>Ini adalah konten default untuk halaman Info. Silakan update melalui dashboard admin.</p>',
            'image' => null, // bisa default null, nanti admin upload sendiri
        ]);
    }
}
