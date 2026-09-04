<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $fillable = ['nama_kriteria', 'bobot_global'];
    public function subKriterias()
    {
        return $this->hasMany(SubKriteria::class);
    }
}