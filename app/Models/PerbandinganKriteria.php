<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerbandinganKriteria extends Model
{
    protected $table = 'perbandingan_kriteria';

    protected $primaryKey = 'id_perbandingan';

    protected $fillable = [
        'kriteria_1',
        'kriteria_2',
        'nilai_perbandingan'
    ];

    public function kriteria1()
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_1', 'id_kriteria');
    }

    public function kriteria2()
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_2', 'id_kriteria');
    }
}
