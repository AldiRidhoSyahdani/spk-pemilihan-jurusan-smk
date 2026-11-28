<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $primaryKey = 'id_penilaian';

    protected $fillable = [
        'id_siswa',
        'minat',
        'minat_1',
        'minat_2',
        'minat_3',
        'minat_4',
        'minat_5',
        'minat_6',
        'minat_7',
        'minat_8',
        'minat_9',
        'minat_10',
        'minat_11',
        'minat_12',
        'minat_13',
        'akademik',
        'prestasi',
        'lingkungan',
        'penilaian_guru',
        'ekstrakurikuler'
    ];

    public function siswa()
    {
        return $this->belongsTo(
            Siswa::class,
            'id_siswa'
        );
    }
}