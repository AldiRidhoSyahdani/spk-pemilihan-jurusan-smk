<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('guru')->updateOrInsert(
            ['username' => 'guru_bk'],
            [
                'nama' => 'Budi Santoso, S.Pd.',
                'nip' => '198501012010011001',
                'jk' => 'L',
                'email' => 'budibk@gmail.com',
                'role' => 'Guru BK',
                'password' => Hash::make('guru123'),
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        DB::table('guru')->updateOrInsert(
            ['username' => 'wali_kelas'],
            [
                'nama' => 'Siti Aminah, S.Pd.',
                'nip' => '198705052015022002',
                'jk' => 'P',
                'email' => 'sitiklas@gmail.com',
                'role' => 'Wali Kelas',
                'password' => Hash::make('guru123'),
                'created_at' => now(),
                'updated_at' => now()
            ]
        );
    }
}
