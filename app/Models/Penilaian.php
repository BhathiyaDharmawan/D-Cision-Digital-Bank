<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;
    protected $table = 'penilaians';
    protected $fillable = [
        'alternatif_id',
        'sub_kriteria_id',
        'nilai'
    ];
    public function alternatif()
    {
        return $this->belongsTo(Alternatif::class);
    }
    public function subKriteria()
    {
        return $this->belongsTo(SubKriteria::class);
    }
}