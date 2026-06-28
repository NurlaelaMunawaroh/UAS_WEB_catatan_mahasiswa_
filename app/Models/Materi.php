<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $fillable = [
        'user_id',
        'mata_kuliah_id',
        'nama_matakuliah',
        'judul_materi',
        'catatan',
        'file_materi'
    ];

    public function mataKuliah()
    {
        return $this->belongsTo(
            MataKuliah::class,
            'mata_kuliah_id'
        );
    }
}