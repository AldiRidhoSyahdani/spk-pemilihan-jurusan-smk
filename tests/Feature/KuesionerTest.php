<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Siswa;
use App\Models\Penilaian;
use Illuminate\Foundation\Testing\RefreshDatabase;

class KuesionerTest extends TestCase
{
    use RefreshDatabase;
    public function test_kuesioner_validation_fails_if_unanswered(): void
    {
        // Session with student ID
        $sessionData = [
            'id_siswa' => 1,
            'role' => 'siswa',
            'nama' => 'Test Siswa'
        ];

        // Submit incomplete data (only 1 question answered)
        $response = $this->withSession($sessionData)->post('/siswa/kuesioner', [
            'minat_1' => 4,
        ]);

        $response->assertSessionHasErrors([
            'minat_2', 'minat_13', 'lingk_1', 'lingk_5'
        ]);
    }

    public function test_kuesioner_stores_successfully_when_all_answered(): void
    {
        $id_siswa = \App\Models\Siswa::first()?->id_siswa ?? \DB::table('siswa')->insertGetId([
            'nis' => '999999',
            'nama' => 'Test Siswa',
            'jk' => 'L',
            'kelas' => '9A',
            'username' => 'test_siswa',
            'password' => \Hash::make('123'),
        ]);

        $sessionData = [
            'id_siswa' => $id_siswa,
            'role' => 'siswa',
            'nama' => 'Test Siswa'
        ];

        $payload = [];
        // Fill all 13 minat questions with 5
        for ($i = 1; $i <= 13; $i++) {
            $payload["minat_$i"] = 5;
        }
        // Fill all 5 lingk questions with 4
        for ($i = 1; $i <= 5; $i++) {
            $payload["lingk_$i"] = 4;
        }

        $response = $this->withSession($sessionData)->post('/siswa/kuesioner', $payload);

        $response->assertRedirect(route('siswa.dashboard'));
        $response->assertSessionHas('success', 'Kuesioner berhasil disimpan.');
    }
}
