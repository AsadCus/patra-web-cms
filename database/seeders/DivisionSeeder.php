<?php

namespace Database\Seeders;

use App\Models\Division;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DivisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $divisions = [
            ['Customer Service Division', 'CSD', 'Divisi ini bertanggung jawab untuk menangani pertanyaan umum, permintaan bantuan, dan masalah pelanggan.'],
            ['Technical Support Division', 'TSD', 'Divisi ini memiliki agen yang memiliki pengetahuan teknis yang mendalam tentang produk atau layanan perusahaan.'],
            ['Human Resources Division', 'HRD', 'Divisi ini mengurus rekrutmen, pelatihan, penilaian kinerja, dan semua masalah SDM yang terkait.'],
        ];

        foreach ($divisions as $division) {
            Division::create([
                'name' => $division[0],
                'acronym' => $division[1],
                'desc' => $division[2],
            ]);
        }
    }
}
