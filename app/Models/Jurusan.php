<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $table = 'jurusan';

    protected $primaryKey = 'id_jurusan';

    protected $fillable = [
        'kode_jurusan',
        'nama_jurusan',
        'deskripsi'
    ];

    public function hasil()
    {
        return $this->hasMany(
            HasilRekomendasi::class,
            'id_jurusan'
        );
    }

    public function sekolahs()
    {
        return $this->belongsToMany(
            Sekolah::class,
            'jurusan_sekolah',
            'id_jurusan',
            'id_sekolah'
        );
    }
}