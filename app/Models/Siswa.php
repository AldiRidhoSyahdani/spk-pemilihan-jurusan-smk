<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Guru;
use App\Models\Penilaian;
use App\Models\HasilRekomendasi;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $primaryKey = 'id_siswa';

    protected $fillable = [
        'nis',
        'nama',
        'jk',
        'kelas',
        'id_guru',
        'username',
        'password'
    ];

    protected $hidden = [
        'password'
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }

    public function penilaian()
    {
        return $this->hasOne(Penilaian::class, 'id_siswa', 'id_siswa');
    }

    public function hasilRekomendasi()
    {
        return $this->hasMany(HasilRekomendasi::class, 'id_siswa', 'id_siswa');
    }
}