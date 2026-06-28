<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliahs';

    protected $fillable = [
        'user_id',
        'nama_matakuliah',
        'sks',
        'nama_dosen',
        'hari',
        'jam',
        'ruang_kelas'
    ];

    public function materis()
    {
        return $this->hasMany(
            Materi::class,
            'mata_kuliah_id'
        );
    }
}