<?php

namespace Database\Seeders;

use App\Models\MateriEdukasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GambarEdukasiSeeder extends Seeder
{
    public function run(): void
    {
        foreach (MateriEdukasi::whereNull('gambar')->get() as $materi) {
            $nama = Str::slug($materi->judul).'.jpg';
            $asal = database_path('seeders/images/edukasi/'.$nama);

            if (is_file($asal)) {
                Storage::disk('public')->put('edukasi/'.$nama, file_get_contents($asal));
                $materi->update(['gambar' => 'edukasi/'.$nama]);
                $this->command?->info('Gambar dipasang: '.$materi->judul);
            }
        }
    }
}
