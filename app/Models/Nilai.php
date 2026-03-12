<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $fillable = [
        'nis',
        'id_ujian',
        'nilai',
        'status_lulus'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class,'nis','nis');
    }

    public function ujian()
    {
        return $this->belongsTo(Ujian::class,'id_ujian','id_ujian');
    }
}
