<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    // Pastikan nama tabel sesuai dengan yang ada di database (jamak)
    protected $table = 'penilaians';

    // Izinkan kolom-kolom ini diisi secara massal
    protected $fillable = [
        'alternatif_id',
        'sub_kriteria_id',
        'nilai'
    ];

    // Hubungkan ke Model Alternatif
    public function alternatif()
    {
        return $this->belongsTo(Alternatif::class);
    }

    // Hubungkan ke Model SubKriteria
    public function subKriteria()
    {
        return $this->belongsTo(SubKriteria::class);
    }
}