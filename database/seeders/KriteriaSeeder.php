<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $kriterias = [
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Minat',
                'atribut' => 'benefit',
                'keterangan' => 'Skor minat berdasarkan kuesioner minat siswa.'
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Nilai Akademik',
                'atribut' => 'benefit',
                'keterangan' => 'Nilai rata-rata rapor semester 1-5.'
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Prestasi',
                'atribut' => 'benefit',
                'keterangan' => 'Skor prestasi akademik/non-akademik siswa.'
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Faktor Lingkungan',
                'atribut' => 'benefit',
                'keterangan' => 'Skor kuesioner faktor lingkungan siswa.'
            ],
            [
                'kode_kriteria' => 'C5',
                'nama_kriteria' => 'Penilaian Guru',
                'atribut' => 'benefit',
                'keterangan' => 'Rekomendasi penilaian dari Wali Kelas atau Guru BK.'
            ],
            [
                'kode_kriteria' => 'C6',
                'nama_kriteria' => 'Ekstrakurikuler',
                'atribut' => 'benefit',
                'keterangan' => 'Nilai kegiatan ekstrakurikuler.'
            ],
        ];

        foreach ($kriterias as $kriteria) {
            DB::table('kriteria')->updateOrInsert(
                ['kode_kriteria' => $kriteria['kode_kriteria']],
                [
                    'nama_kriteria' => $kriteria['nama_kriteria'],
                    'atribut' => $kriteria['atribut'],
                    'keterangan' => $kriteria['keterangan'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }
    }
}
