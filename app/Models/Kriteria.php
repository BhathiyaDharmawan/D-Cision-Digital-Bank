<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    // Agar bisa mengambil sub-kriteria dari kriteria utama
    protected $fillable = ['nama_kriteria', 'bobot_global'];
    public function subKriterias()
    {
        return $this->hasMany(SubKriteria::class);
    }
}