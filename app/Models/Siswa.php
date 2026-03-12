<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $primaryKey = 'nis';
    public $incrementing = false;

    protected $fillable = ['nis','nama','alamat'];

    public function peserta()
    {
        return $this->hasMany(Peserta::class,'nis','nis');
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class,'nis','nis');
    }
}
