<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $fillable = [
        'nis',
        'id_ujian'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class,'nis');
    }

    public function ujian()
    {
        return $this->belongsTo(Ujian::class,'id_ujian');
    }
}
