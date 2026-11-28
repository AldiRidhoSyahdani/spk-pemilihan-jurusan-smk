<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('jurusan')->insert([

            [
                'kode_jurusan' => 'RPL',
                'nama_jurusan' => 'Rekayasa Perangkat Lunak',
                'deskripsi' => 'Mempelajari pemrograman, pengembangan aplikasi web, desktop, mobile, dan basis data.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'kode_jurusan' => 'TKJ',
                'nama_jurusan' => 'Teknik Komputer dan Jaringan',
                'deskripsi' => 'Mempelajari instalasi, konfigurasi, administrasi, dan pemeliharaan jaringan komputer.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'kode_jurusan' => 'MM',
                'nama_jurusan' => 'Multimedia',
                'deskripsi' => 'Mempelajari desain grafis, fotografi, videografi, animasi, dan multimedia interaktif.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'kode_jurusan' => 'AKL',
                'nama_jurusan' => 'Akuntansi',
                'deskripsi' => 'Mempelajari pencatatan transaksi keuangan, perpajakan, dan laporan keuangan.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'kode_jurusan' => 'MPLB',
                'nama_jurusan' => 'Manajemen Perkantoran',
                'deskripsi' => 'Mempelajari administrasi perkantoran, surat-menyurat, arsip, dan pelayanan bisnis.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'kode_jurusan' => 'BD',
                'nama_jurusan' => 'Bisnis Digital',
                'deskripsi' => 'Mempelajari pemasaran digital, e-commerce, media sosial, dan kewirausahaan digital.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'kode_jurusan' => 'PH',
                'nama_jurusan' => 'Perhotelan',
                'deskripsi' => 'Mempelajari pelayanan hotel, front office, housekeeping, dan hospitality.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'kode_jurusan' => 'TBG',
                'nama_jurusan' => 'Tata Boga',
                'deskripsi' => 'Mempelajari pengolahan makanan, minuman, tata hidang, dan usaha kuliner.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'kode_jurusan' => 'TKR',
                'nama_jurusan' => 'Teknik Kendaraan Ringan',
                'deskripsi' => 'Mempelajari perawatan, diagnosis, dan perbaikan kendaraan roda empat.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'kode_jurusan' => 'TSM',
                'nama_jurusan' => 'Teknik Sepeda Motor',
                'deskripsi' => 'Mempelajari perawatan, servis, dan perbaikan kendaraan roda dua.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'kode_jurusan' => 'FAR',
                'nama_jurusan' => 'Farmasi',
                'deskripsi' => 'Mempelajari pelayanan kefarmasian, obat-obatan, dan dasar ilmu kesehatan.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'kode_jurusan' => 'KPR',
                'nama_jurusan' => 'Keperawatan',
                'deskripsi' => 'Mempelajari pelayanan kesehatan dasar, perawatan pasien, dan etika profesi keperawatan.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

        ]);
    }
}