<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SekolahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sekolah')->insert([

            [
                'nama_sekolah' => 'SMK Negeri 1 Cirebon',
                'alamat' => 'Jl. Perjuangan, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Negeri 2 Cirebon',
                'alamat' => 'Jl. Dr. Cipto Mangunkusumo No. 202, Pekiringan, Kesambi, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Negeri 3 Cirebon',
                'alamat' => 'Jl. Cipto Mangunkusumo No. 81, Pekiringan, Kesambi, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Negeri 4 Cirebon',
                'alamat' => 'Jl. Kalijaga No. 1, Pegambiran, Lemahwungkuk, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Wahidin Cirebon',
                'alamat' => 'Jl. Dr. Wahidin No. 21, Sukapura, Kejaksan, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Veteran Cirebon',
                'alamat' => 'Jl. Pemuda No. 33, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Informatika Al-Irsyad Al-Islamiyyah',
                'alamat' => 'Jl. Perjuangan No. 31, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Telkom Sekar Kemuning',
                'alamat' => 'Jl. Sekar Kemuning No. 36, Karyamulya, Kesambi, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Presiden Cirebon',
                'alamat' => 'Jl. Dr. Cipto Mangunkusumo, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Pariwisata Kota Cirebon',
                'alamat' => 'Jl. Perjuangan No. 4, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Cipto Cirebon',
                'alamat' => 'Jl. Melati Suci IX No. 27D, Kesambi, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Widya Utama Cirebon',
                'alamat' => 'Jl. Ciremai Raya, Harjamukti, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Budi Arti Cirebon',
                'alamat' => 'Jl. Pangeran Drajat No. 59, Drajat, Kesambi, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Kartika XIX-3 Cirebon',
                'alamat' => 'Jl. Karang Jalak No. 61, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Nasional Cirebon',
                'alamat' => 'Jl. Perjuangan Binawan V No. 1, Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Gracika Cirebon',
                'alamat' => 'Jl. Perjuangan, Karyamulya, Kesambi, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            [
                'nama_sekolah' => 'SMK Buana Bahari Cirebon',
                'alamat' => 'Jl. Swasembada No. 15, Karyamulya, Kesambi, Kota Cirebon, Jawa Barat',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

        ]);
    }
}