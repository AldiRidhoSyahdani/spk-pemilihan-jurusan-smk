<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    public function siswa()
{
    return $this->hasMany(Siswa::class, 'id_guru', 'id_guru');
}
    protected $table = 'guru';

    protected $primaryKey = 'id_guru';

    protected $fillable = [
        'nama',
        'nip',
        'jk',
        'email',
        'role',
        'username',
        'password'
    ];

    protected $hidden = [
        'password'
    ];
}
