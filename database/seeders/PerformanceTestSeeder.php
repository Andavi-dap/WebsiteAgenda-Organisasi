<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PerformanceTestSeeder extends Seeder
{
    public function run(): void
    {
        $divisions = config('haruna.divisi', ['Kominfo', 'Pendidikan', 'Kerohanian', 'Olahraga']);
        $rows = [];
        
        for ($i = 1; $i <= 500; $i++) {
            $date = Carbon::now()->addDays(rand(-60, 60))->format('Y-m-d');
            $rows[] = [
                'nama_kegiatan' => 'Kegiatan Uji Performa #' . $i,
                'deskripsi' => 'Deskripsi uji beban performa ke-' . $i,
                'tanggal' => $date,
                'waktu' => '10:00:00',
                'lokasi' => 'Gedung E Lt. ' . rand(1, 4),
                'divisi' => $divisions[array_rand($divisions)],
                'pic' => 'PIC ' . $i,
                'status' => strtotime($date) < time() ? 'selesai' : 'akan datang',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('kegiatans')->insert($chunk);
        }
    }
}
