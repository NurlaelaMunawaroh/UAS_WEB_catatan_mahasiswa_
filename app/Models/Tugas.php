<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $fillable = [

        'user_id',

        'nama_matakuliah',

        'judul_tugas',

        'deadline',

        'deskripsi',

        'status'

    ];
}