<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilRekomendasi extends Model
{
    protected $table = 'hasil_rekomendasi';

    protected $primaryKey = 'id_hasil';

    protected $fillable = [
        'id_siswa',
        'id_jurusan',
        'nilai_preferensi',
        'ranking'
    ];

    public function siswa()
    {
        return $this->belongsTo(
            Siswa::class,
            'id_siswa'
        );
    }

    public function jurusan()
    {
        return $this->belongsTo(
            Jurusan::class,
            'id_jurusan'
        );
    }
}